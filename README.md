# WordPress.com Connection Lab

A minimal test plugin that connects a self-hosted WordPress site to WordPress.com using the same Jetpack Connection Composer package WooCommerce bundles. Once connected, the site can use the [WordPress.com MCP server](https://wordpress.com/support/mcp/).

The plugin only initializes Jetpack Connection and its REST authentication. It adds no settings page, custom abilities, or MCP server, and it doesn't require WooCommerce, the full Jetpack plugin, or the MCP Adapter.

<img width="1680" height="1000" alt="Screenshot 2026-12-17 at 4 08 33 PM" src="https://github.com/user-attachments/assets/3efe7751-19a6-4bb1-83f5-ca90a509b1d6" />

## Try it

1. Install and activate the plugin on a publicly reachable WordPress test site. If building from source, run `composer install --no-dev` first.
2. In wp-admin, go to **Settings → Connectors** and connect to WordPress.com.
3. Enable MCP access for the test site in WordPress.com and open it in a connected client.

On Pressable, we verified that the official WordPress app could read an unpublished draft with full Jetpack inactive and neither WooCommerce nor the MCP Adapter installed. This is a proof of concept, not a compatibility guarantee for every host.

