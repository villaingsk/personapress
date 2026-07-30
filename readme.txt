=== PersonaPress ===
Contributors: krefstudio
Tags: openai, chatgpt, article generator, ai writing, auto pilot
Requires at least: 5.6
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 0.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI draft writing workflow for WordPress with author personas, writing rules, keyword queue, and image generation settings.

== Description ==

PersonaPress is an AI-powered article generation plugin for WordPress. It features an Auto-Pilot engine that does mini-research on your WordPress categories, queues highly relevant evergreen and trending keywords, and automatically writes the articles using your predefined Author Personas. 

Features:
*   **Auto-Pilot Engine:** Set daily limits, stop dates, and let the plugin research and generate content automatically.
*   **Author Personas:** Create different author profiles with unique writing styles, tones, and vocabulary preferences.
*   **Keyword Queue:** Manage, import, and review keywords before they are processed by the AI.
*   **Content Briefs:** Pre-generate content outlines to review the AI's search intent and angle.
*   **Duplicate Guard:** Automatically skip duplicate topics to prevent keyword cannibalization.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/personapress` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to PersonaPress -> Settings and enter your OpenAI API Key.
4. (Optional) Configure the Auto-Pilot limits and start the engine.

== Changelog ==

= 0.3.0 =
* Release Date: July 30, 2026
* Feature: Added Google Gemini (AI Studio) multi-provider support alongside OpenAI.
* Feature: Added Autopilot Niche Research allowing authors to automatically research keywords matching their specific niche.
* Feature: Redesigned all Admin UI layouts (Dashboard, Generate Draft, Keywords, Authors, Writing Rules) into a clean, modern 70/30 card-based layout with sticky sidebar instructions.
* Feature: Added clear explanation texts and helper descriptions below all form fields to guide usage.
* Fix: Solved PHP type-hint issues and database migration fallbacks to prevent errors.
* Fix: Updated OpenAI and Gemini API model lists to match active 2026 models (removed deprecated models).

= 0.2.0 =
* Release Date: June 23, 2026
* Feature: Added Auto-Pilot engine for fully autonomous keyword research and article generation based on categories.
* Feature: Added daily generation limits and end date configuration for Auto-Pilot.
* Fix: Resolved bug with OpenAI API payload structure and response parsing (`/chat/completions` endpoint update).
* Fix: Fixed UI issue where action buttons were disabled incorrectly despite API key presence.
* Tweak: Changed Author mapping to use `rotate_round_robin` for Auto-Pilot generated tasks.

= 0.1.0 =
* Release Date: June 20, 2026
* Initial beta release. Includes keyword queue, manual article generation, and author persona management.
