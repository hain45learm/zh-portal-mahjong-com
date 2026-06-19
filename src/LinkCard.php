<?php

/**
 * Generates a safe, escaped HTML snippet for rendering a link card.
 *
 * @param string $url        The target URL.
 * @param string $title      The display title for the card.
 * @param string $subtitle   A supporting line of text (e.g., a tagline or description).
 * @param string $domain     The source domain or brand name.
 *
 * @return string            Escaped HTML fragment.
 */
function renderLinkCardHtml(string $url, string $title, string $subtitle, string $domain): string
{
    $escapedUrl      = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $escapedTitle    = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $escapedSubtitle = htmlspecialchars($subtitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $escapedDomain   = htmlspecialchars($domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $html = <<<HTML
    <div class="link-card">
        <a href="{$escapedUrl}" target="_blank" rel="noopener noreferrer" class="link-card__anchor">
            <div class="link-card__content">
                <span class="link-card__title">{$escapedTitle}</span>
                <span class="link-card__subtitle">{$escapedSubtitle}</span>
                <span class="link-card__domain">{$escapedDomain}</span>
            </div>
        </a>
    </div>
    HTML;

    return $html;
}

/**
 * Returns example link card data that can be used for demonstration or testing.
 *
 * @return array<int, array<string, string>>
 */
function getExampleLinkCards(): array
{
    return [
        [
            'url'      => 'https://zh-portal-mahjong.com',
            'title'    => '麻将胡了',
            'subtitle' => '经典国粹，指尖竞技',
            'domain'   => 'zh-portal-mahjong.com',
        ],
        [
            'url'      => 'https://zh-portal-mahjong.com/strategy',
            'title'    => '麻将胡了 - 高手进阶',
            'subtitle' => '掌握牌局，运筹帷幄',
            'domain'   => 'zh-portal-mahjong.com',
        ],
    ];
}

// --- Optional: usage example (only runs when executed directly) ---
if (PHP_SAPI === 'cli' && !isset($_SERVER['HTTP_HOST'])) {
    $cards = getExampleLinkCards();

    foreach ($cards as $card) {
        echo renderLinkCardHtml(
            $card['url'],
            $card['title'],
            $card['subtitle'],
            $card['domain']
        ) . "\n\n";
    }
}