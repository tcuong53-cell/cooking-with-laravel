## Summary

Adds detection and user-friendly handling for Firecrawl credit/quota exhaustion.

### Changes

- **New Exception:** `FirecrawlQuotaExceededException` (HTTP 402) for quota exhaustion scenarios
- **FirecrawlRecipeParserService:** Detects quota limits via HTTP 402 status and error message keywords; throws specific exception
- **RecipeParsingService:** Stops fallback chain immediately when quota exceeded
- **ImportController:** Catches quota exception → flashes clear error message + sends warning to Bugsnag with context (user ID, email, URL, parser)
- **Translations:** Added user-friendly error messages for EN and NL

### User Impact

Users see a clear message when Firecrawl credits are exhausted:
> "Firecrawl credits are exhausted. Recipes cannot be imported using Firecrawl until credits are replenished. Please try again later or contact support if this issue persists."

Developer receives Bugsnag warnings with full context for proactive monitoring.

### Technical Details

- HTTP 402 (Payment Required) used for quota responses
- Fallback chain stops on quota (no point trying other parsers when credits exhausted)
- Detection: HTTP 402 OR error keywords (quota, insufficient credit, payment required, billing)
- Bugsnag notification includes: user_id, user_email, url, parser, error_message

Fixes #358
