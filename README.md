# Metatag Summary Fallback

Automatically provides fallback descriptions for metatags when node summaries are empty.

## Purpose

This module extends the Drupal metatag system to automatically use trimmed body content as a fallback for description metatags (meta description, og:description, twitter:description) when a node doesn't have an explicit summary field value.

This ensures your pages always have relevant, unique meta descriptions without requiring editors to maintain separate summary fields for every piece of content.

## Features

- **Automatic fallback**: If a node has no summary, uses the first 160 characters of the body text
- **Clean text only**: Strips all HTML tags and decodes HTML entities before using as fallback
- **Supports multiple tags**: Works with:
  - Standard `<meta name="description">`
  - Open Graph `og:description`
  - Twitter Cards `twitter:description`
- **Token-based**: Integrates seamlessly with metatag's `[node:summary]` token system
- **Zero configuration**: No admin UI needed; works automatically on all content types using metatag defaults

## How It Works

1. Metatag configuration uses `[node:summary]` token for description fields
2. When a node is rendered, if the summary is empty but body content exists, this module:
   - Strips all HTML from the body
   - Decodes HTML entities to plain text
   - Truncates to 160 characters (standard meta description length)
   - Substitutes this trimmed text for the `[node:summary]` token
3. Metatag then renders the description with the fallback content

## Installation

1. Place the module in `/web/modules/custom/metatag_summary_fallback/`
2. Enable it via Drush:
   ```bash
   drush pm:install metatag_summary_fallback
   ```
   Or via the Drupal admin UI

## Dependencies

- **Drupal 10+**
- **Metatag** module

## Configuration

No configuration needed. The module works automatically with any metatag configuration that uses `[node:summary]` as the token for description fields.

### Metatag Setup

Ensure your metatag defaults use `[node:summary]` for description fields:

```yaml
# Example metatag.metatag_defaults.node__article.yml
tags:
  description: '[node:summary]'
  og_description: '[node:summary]'
  twitter_cards_description: '[node:summary]'
```

With this module installed, these will automatically fall back to trimmed body content if summary is empty.

## Testing

To test the fallback:

1. Create a node with body content but no summary
2. View the page source or use a metatag browser extension
3. Verify the meta description contains trimmed body text (first 160 chars)

## Performance

Minimal impact. The hook only runs when processing metatags and only checks field values (no database queries).

## Author

Claude Code

## License

GPL-2.0+
