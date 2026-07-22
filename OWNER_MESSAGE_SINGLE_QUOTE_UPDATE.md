# Owner Message Single Quote Update

- Removed the separate legacy **Main quote** input from the admin form.
- Renamed the former **Supporting paragraph** input to **Main quote**.
- The frontend now displays only this field as the owner's quote.
- The existing supporting-paragraph typography, color, size, and line-height are preserved.
- Opening and closing quotation marks are added automatically.
- No database migration is required; the old `quote` column remains for backward compatibility but is no longer used by this section.
