MXMM Icon Enhancer

A tiny plugin that automatically adds icons and optional descriptions to Max Mega Menu items using data attributes.

Features

Auto-detect menu items using data-icon=""

Injects:

Icon image

Title

Optional description line

Supports any image format (SVG/PNG/JPG)

No menu editor changes required

Lightweight CSS and JS injection

Usage Example

Add attributes to any Max Mega Menu item:

<li class="mega-menu-item" 
     data-icon="/icons/home.svg" 
     data-desc="Latest updates">
    <a href="#">Home</a>
</li>


This automatically transforms into:

Left icon

Bold label

Small, grey description

Installation

Upload plugin folder to /wp-content/plugins/.

Activate plugin.

Add data-icon (and optional data-desc) to any menu item.

Code Structure

One PHP file

Minimal CSS injected inline

JS handles enhancement on render

Purpose

This plugin demonstrates how to enrich Max Mega Menu items with icons and micro-descriptions for a more visual, user-friendly navigation.