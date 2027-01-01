<?php

declare(strict_types=1);

namespace Drupal\Tests\anhur\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Anhur's sticky header sticks below a top admin bar, not under it.
 *
 * WHY THIS EXISTS. The W3CSS Theme writes the height of a fixed admin bar as
 * --w3css-offset-top, and its own .w3-sticky reads it. Anhur's header is
 * sticky by its own rule, which has to read the same value, or the bar covers
 * the menu and search buttons once the page scrolls.
 *
 * @license SPDX-License-Identifier: GPL-2.0-or-later
 *
 * @group anhur
 */
#[Group('anhur')]
class StickyHeaderAdminBarTest extends TestCase {

  /**
   * The header sticks at the measured offset, never at a bare 0.
   */
  public function testHeaderUsesTheMeasuredOffset(): void {
    $css = (string) file_get_contents(dirname(__DIR__, 3) . '/css/anhur-style.css');
    $this->assertSame(1, preg_match_all('/\.w3css-page-wrapper > header \{([^}]*position: sticky;[^}]*)\}/', $css, $rules), 'Control: one rule makes the header sticky.');
    $this->assertMatchesRegularExpression('/(?:inset-block-start|top): var\(--w3css-offset-top, 0(?:px)?\);/', $rules[1][0], 'The sticky header reads the admin bar height.');
  }

}
