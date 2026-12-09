<?php

namespace Drupal\Tests\blaetter_formatters\Unit;

use Drupal\blaetter_formatters\Hook\TitlePrefixHooks;
use Drupal\Core\Site\Settings;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests the environment prefix of the page title.
 */
#[CoversClass(TitlePrefixHooks::class)]
#[Group('blaetter_formatters')]
class TitlePrefixHooksTest extends UnitTestCase {

  /**
   * Cases: setting value and expected title parts.
   */
  public static function prefixProvider(): array {
    return [
      'no setting' => [NULL, ['title' => 'Inhalt', 'name' => 'Blätter']],
      'empty' => ['', ['title' => 'Inhalt', 'name' => 'Blätter']],
      'not a string' => [TRUE, ['title' => 'Inhalt', 'name' => 'Blätter']],
      'stage' => ['STAGE', ['blaetter_prefix' => 'STAGE', 'title' => 'Inhalt', 'name' => 'Blätter']],
    ];
  }

  /**
   * The prefix comes first, the other parts keep their order.
   */
  #[DataProvider('prefixProvider')]
  public function testPreprocessHtml(mixed $prefix, array $expected): void {
    new Settings($prefix === NULL ? [] : ['palm_title_prefix' => $prefix]);
    $variables = ['head_title' => ['title' => 'Inhalt', 'name' => 'Blätter']];
    (new TitlePrefixHooks())->preprocessHtml($variables);
    $this->assertSame($expected, $variables['head_title']);
  }

}
