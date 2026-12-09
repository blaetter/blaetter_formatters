<?php

namespace Drupal\blaetter_formatters\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Hook\Order\Order;
use Drupal\Core\Site\Settings;

/**
 * Shows the environment (local, stage) in the browser tab.
 */
class TitlePrefixHooks {

  /**
   * Implements hook_preprocess_html().
   *
   * Puts $settings['palm_title_prefix'] of settings.php (e.g. 'LOKAL' or
   * 'STAGE') in front of the title of every page, in every theme (Palm and the
   * admin theme). The name of the setting comes from Palm, which did this
   * first for the frontend only. Runs last of the modules, after
   * metatag_preprocess_html() replaced the title. Without the setting (live)
   * the title stays as it is.
   */
  #[Hook('preprocess_html', order: Order::Last)]
  public function preprocessHtml(array &$variables): void {
    $prefix = Settings::get('palm_title_prefix');
    if (is_string($prefix) && $prefix !== '') {
      $variables['head_title'] = ['blaetter_prefix' => $prefix] + ($variables['head_title'] ?? []);
    }
  }

}
