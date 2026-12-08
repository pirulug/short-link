<?php

class AntiXSS {
  /** @var array<string, string> */
  private array $patterns = [
    '/<script\b[^>]*>.*?<\/script>/is'                   => '',
    '/<iframe\b[^>]*>.*?<\/iframe>/is'                   => '',
    '/<object\b[^>]*>.*?<\/object>/is'                   => '',
    '/<embed\b[^>]*>.*?<\/embed>/is'                     => '',
    '/<applet\b[^>]*>.*?<\/applet>/is'                   => '',
    '/<form\b[^>]*>.*?<\/form>/is'                       => '',
    '/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i' => '',
    '/javascript\s*:/i'                                  => '',
  ];

  /**
   * Limpia y escapa una cadena para prevenir XSS.
   *
   * @param mixed $input
   * @return string
   */
  public function clean($input): string {
    if ($input === null || is_array($input) || is_object($input)) {
      return '';
    }

    $value = trim((string) $input);

    foreach ($this->patterns as $pattern => $replacement) {
      $cleaned = preg_replace($pattern, $replacement, $value);
      if ($cleaned !== null) {
        $value = $cleaned;
      }
    }

    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
  }
}
