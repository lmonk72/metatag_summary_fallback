<?php

namespace Drupal\Tests\metatag_summary_fallback\Unit;

use Drupal\Tests\UnitTestCase;
use Drupal\node\NodeInterface;

/**
 * Tests for metatag_summary_fallback module.
 *
 * @group metatag_summary_fallback
 */
class MetatagSummaryFallbackTest extends UnitTestCase {

  /**
   * Test that the fallback function replaces empty summary tokens with body text.
   */
  public function testSummaryFallbackWithEmptySummary() {
    // Create a mock node with body but no summary.
    $node = $this->createMock(NodeInterface::class);
    $body_field = (object) [
      'value' => '<p>This is body content. It contains multiple sentences for testing truncation.</p>',
      'summary' => '',
    ];

    $node->expects($this->any())
      ->method('hasField')
      ->with('body')
      ->willReturn(TRUE);

    $node->expects($this->any())
      ->method('__get')
      ->with('body')
      ->willReturn($body_field);

    // Simulate metatags with summary tokens.
    $metatags = [
      'description' => '[node:summary]',
      'og_description' => '[node:summary]',
      'twitter_cards_description' => '[node:summary]',
    ];

    $context = ['entity' => $node];

    // Call the hook function.
    metatag_summary_fallback_metatags_alter($metatags, $context);

    // Verify the tokens were replaced with fallback content.
    $this->assertNotEquals('[node:summary]', $metatags['description']);
    $this->assertStringContainsString('This is body content', $metatags['description']);
  }

  /**
   * Test that fallback is not applied when summary exists.
   */
  public function testNoFallbackWhenSummaryExists() {
    // Create a mock node with both body and summary.
    $node = $this->createMock(NodeInterface::class);
    $body_field = (object) [
      'value' => '<p>Body content</p>',
      'summary' => 'This is the summary',
    ];

    $node->expects($this->any())
      ->method('hasField')
      ->with('body')
      ->willReturn(TRUE);

    $node->expects($this->any())
      ->method('__get')
      ->with('body')
      ->willReturn($body_field);

    // Metatags with summary tokens.
    $metatags = [
      'description' => '[node:summary]',
      'og_description' => '[node:summary]',
    ];

    $context = ['entity' => $node];

    // Call the hook function.
    metatag_summary_fallback_metatags_alter($metatags, $context);

    // Tokens should NOT be replaced since summary exists.
    $this->assertEquals('[node:summary]', $metatags['description']);
    $this->assertEquals('[node:summary]', $metatags['og_description']);
  }

  /**
   * Test that text is truncated to 160 characters.
   */
  public function testTruncationTo160Chars() {
    $node = $this->createMock(NodeInterface::class);
    // Create a very long body text.
    $long_text = str_repeat('This is a very long sentence that should be truncated. ', 5);
    $body_field = (object) [
      'value' => $long_text,
      'summary' => '',
    ];

    $node->expects($this->any())
      ->method('hasField')
      ->with('body')
      ->willReturn(TRUE);

    $node->expects($this->any())
      ->method('__get')
      ->with('body')
      ->willReturn($body_field);

    $metatags = [
      'description' => '[node:summary]',
    ];

    $context = ['entity' => $node];
    metatag_summary_fallback_metatags_alter($metatags, $context);

    // Verify truncation and ellipsis.
    $this->assertLessThanOrEqual(163, strlen($metatags['description']));
    $this->assertStringEndsWith('...', $metatags['description']);
  }

  /**
   * Test that HTML tags are stripped from fallback text.
   */
  public function testHtmlStrippingFromFallback() {
    $node = $this->createMock(NodeInterface::class);
    $body_field = (object) [
      'value' => '<p>This has <strong>bold</strong> and <em>italic</em> text.</p>',
      'summary' => '',
    ];

    $node->expects($this->any())
      ->method('hasField')
      ->with('body')
      ->willReturn(TRUE);

    $node->expects($this->any())
      ->method('__get')
      ->with('body')
      ->willReturn($body_field);

    $metatags = [
      'description' => '[node:summary]',
    ];

    $context = ['entity' => $node];
    metatag_summary_fallback_metatags_alter($metatags, $context);

    // Verify HTML tags were removed.
    $this->assertStringNotContainsString('<p>', $metatags['description']);
    $this->assertStringNotContainsString('<strong>', $metatags['description']);
    $this->assertStringContainsString('This has bold and italic text', $metatags['description']);
  }

}
