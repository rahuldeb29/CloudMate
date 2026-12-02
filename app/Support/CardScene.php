<?php

namespace App\Support;

/**
 * Chooses the animated background scene for a card (components/card-scene.blade.php)
 * from what the card is about: its title first, then its icon.
 *
 *   CardScene::pick('fa-solid fa-shield-halved', 'DDoS protection')  // 'shield'
 *   CardScene::pick(null, 'Our office', 'pin')                        // 'pin' when nothing else fits
 *   CardScene::plan('fa-solid fa-server', 'CS-1')                     // plan cards: 'server', 'store' or 'lock'
 *
 * pick() returns $fallback (null by default) when nothing fits, and the card then has no scene.
 */
class CardScene
{
    /** Title words => scene. Checked in order, so more specific phrases come first. */
    private const TITLES = [
        '/brand name|keep it short|spell|act quickly/i' => 'domain',
        '/think local|local\b|office|address|location|nearby/i' => 'pin',
        '/protect your name|insurance/i' => 'shield',
        '/e-?commerce|online store|woocommerce|shop/i' => 'store',
        '/saas|software|web apps?\b/i' => 'code',
        '/agenc|managed service provider|your clients|clients over|reseller/i' => 'clients',
        '/startup|launch|go live/i' => 'rocket',
        '/freelanc|designer|sitepad|builder|create and preview/i' => 'design',
        '/developer|development|git\b|php|mysql/i' => 'code',
        '/without it staff/i' => 'support',
        '/team|organi[sz]ation|community|career|contacts/i' => 'team',
        '/blog|publish|guide|article|answers|knowledge/i' => 'publish',
        '/review|testimonial|customers say/i' => 'review',
        '/enterprise|business (web|app)|high-traffic|service business|website/i' => 'website',
        '/hardware|bare metal|dedicated serv|whole server/i' => 'chip',
        '/lscache|litespeed|performance|fast/i' => 'speed',
        '/unlock|authori[sz]ation|sign in|ssl|https|encrypt|certificate|trust/i' => 'lock',
        '/ddos|firewall|secur|protect|locked/i' => 'shield',
        '/reliab|uptime|keep it running|stay online|monitor|status/i' => 'pulse',
        '/backup|snapshot|never lose/i' => 'backup',
        '/migrat|transfer|move|moving/i' => 'migrate',
        '/email|inbox|sms|whatsapp/i' => 'email',
        '/hours|24\/7|around the clock|all day|since/i' => 'clock',
        '/search|find|seo|audit/i' => 'search',
        '/plan|checklist|discovery|testing|ready to use|request|quote/i' => 'checklist',
        '/support|help|ticket|talk|ask|consultation|phone|call|reply|escalat/i' => 'support',
        '/resources|vcore|memory|ram\b/i' => 'resources',
        '/scal|grow|report|changed|learn|bigger/i' => 'scale',
        '/ipv6|ipv4|global|worldwide|country/i' => 'globe',
        '/network|connectiv|traffic|gbps|port|uplink/i' => 'network',
        '/root|ssh|shell|terminal|your way/i' => 'terminal',
        '/cpanel|whm|control panel|plesk|dashboard|dns/i' => 'panel',
        '/wordpress|softaculous|1-click|installer|install/i' => 'install',
        '/nvme|storage|speed/i' => 'speed',
        '/database|analytics|sql/i' => 'database',
        '/gam(e|ing)/i' => 'gaming',
        '/virtuali[sz]|package/i' => 'layers',
        '/white-label|branding/i' => 'brand',
        '/billing|invoice|renewal|payment/i' => 'billing',
        '/cost|financ|pric|pay for|energy|less/i' => 'savings',
        '/cloud/i' => 'cloud',
        '/vps|server|rack|power|hosted/i' => 'server',
        '/domain|\.[a-z]{2,4}\b/i' => 'domain',
    ];

    /** Icon name (without fa- prefixes) => scene, for titles that match nothing above. */
    private const ICONS = [
        'bolt' => 'speed', 'gauge-high' => 'speed', 'cpu' => 'speed', 'rocket' => 'rocket',
        'shield' => 'shield', 'shield-halved' => 'shield', 'lock' => 'lock', 'umbrella' => 'shield',
        'asterisk' => 'lock', 'building-shield' => 'lock', 'right-to-bracket' => 'lock',
        'headset' => 'support', 'comments' => 'support', 'ticket' => 'support', 'phone' => 'support',
        'database' => 'database', 'envelope' => 'email', 'envelope-circle-check' => 'email', 'inbox' => 'email',
        'arrow-trend-up' => 'scale', 'chart-simple' => 'scale', 'chart-line' => 'scale', 'arrows-up-to-line' => 'scale',
        'arrow-up-right-dots' => 'scale', 'up-right-and-down-left-from-center' => 'scale',
        'layers' => 'resources', 'memory' => 'resources', 'layer-group' => 'layers', 'box-open' => 'layers',
        'network-wired' => 'network', 'globe' => 'globe', 'terminal' => 'terminal', 'sliders' => 'panel',
        'gear' => 'panel', 'wordpress' => 'install', 'wand-magic-sparkles' => 'install', 'microchip' => 'chip',
        'gamepad' => 'gaming', 'tag' => 'brand', 'tags' => 'savings', 'file-invoice-dollar' => 'billing',
        'file-invoice' => 'billing', 'truck-fast' => 'migrate', 'file-lines' => 'publish', 'book-open' => 'publish',
        'people-group' => 'team', 'users' => 'team', 'user-plus' => 'team', 'user' => 'design',
        'desktop' => 'design', 'pen-ruler' => 'design', 'pen' => 'design', 'sitemap' => 'design', 'code' => 'code',
        'cart-shopping' => 'store', 'cart' => 'store', 'bag-shopping' => 'store', 'store' => 'clients',
        'building' => 'website', 'briefcase' => 'website', 'laptop' => 'website', 'window-maximize' => 'website',
        'location-dot' => 'pin', 'heart-pulse' => 'pulse', 'signal' => 'pulse', 'indian-rupee-sign' => 'savings',
        'clock-rotate-left' => 'backup', 'clock' => 'clock', 'magnifying-glass' => 'search',
        'clipboard-check' => 'checklist', 'list-check' => 'checklist', 'vial-circle-check' => 'checklist',
        'cloud' => 'cloud', 'server' => 'server', 'hard-drive' => 'server', 'warehouse' => 'server',
        'windows' => 'server', 'crown' => 'clients', 'star' => 'review',
    ];

    public static function pick(?string $icon, ?string $title, ?string $fallback = null): ?string
    {
        foreach (self::TITLES as $pattern => $scene) {
            if ($title && preg_match($pattern, $title)) {
                return $scene;
            }
        }

        foreach (preg_split('/\s+/', (string) $icon) as $part) {
            $name = preg_replace('/^fa-/', '', $part);
            if (isset(self::ICONS[$name])) {
                return self::ICONS[$name];
            }
        }

        return $fallback;
    }

    /** A plan card: an online-store plan shows the store, a certificate the lock, any other a server at work. */
    public static function plan(?string $icon, ?string $name): string
    {
        if (preg_match('/e-?commerce|woocommerce|store/i', (string) $name)) {
            return 'store';
        }

        return preg_match('/fa-(lock|asterisk|building-shield|shield)/', (string) $icon) ? 'lock' : 'server';
    }
}
