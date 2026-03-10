# PredefinedSegments

Seeds a set of predefined saved segments so they appear in Matomo's normal Segment Editor.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

## Description

On activation, this plugin creates the following saved segments (visible to all users, global scope):

- Purchased something
- Converted a goal
- Direct referrer
- Used search
- Mobile visitors
- New visitors
- Returning visitors

Other plugins can extend the list by listening to the `PredefinedSegments.getSegments` event and appending entries with a `name` and `definition` key.

## Requirements

- Matomo >= 5.0
- PHP >= 8.1

## Installation

### Manual Installation
1. Download the latest release from GitHub
2. Extract to your `matomo/plugins/` directory as `PredefinedSegments/`
3. Activate the plugin in Administration → Plugins (segments are seeded on activation)

## License

GPL v3+. See [LICENSE](LICENSE) for details.
