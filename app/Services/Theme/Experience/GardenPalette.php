<?php

namespace App\Services\Theme\Experience;

/**
 * The colours of the garden: how a page is lit by day and by night when the merchant chose nothing else.
 *
 * A role that still holds the contract's own colour is drawn as the garden has it, and a colour the merchant chose is drawn as chosen and carried into every light, pane
 * and lamp that is made of it. The customer app holds the same table in garden_colors.dart, so the two are one house.
 */
final class GardenPalette
{
    public const DAY = 'light';

    public const NIGHT = 'dark';

    private const ROLES = [
        self::DAY => [
            'on_accent' => '#14224D', 'background' => '#E8E1F9', 'surface' => '#F3F9FD', 'surface_alt' => '#E8E3FB', 'text' => '#10204F', 'muted_text' => '#644B84',
            'border' => '#DCD6EB', 'highlight' => '#E2B3F6', 'success' => '#0B634E', 'warning' => '#764506', 'error' => '#921A3F', 'glass_tint' => '#F5F7FF',
        ],
        self::NIGHT => [
            'primary' => '#EBC8FA', 'on_primary' => '#14224D', 'on_accent' => '#14224D', 'background' => '#0B0F27', 'surface' => '#132046', 'surface_alt' => '#2F2F75',
            'muted_text' => '#B9A8CC', 'border' => '#303266', 'highlight' => '#E2B3F6', 'success' => '#04E0BC', 'warning' => '#F5CF8B', 'error' => '#F7ACC1',
            'glass_tint' => '#102660',
        ],
    ];

    private const SAND_LAMP = 'linear-gradient(150deg,#F7E8FD,#E2B3F6 46%,#D693F2)';

    private const LIGHTS = [
        self::DAY => [
            'ground' => 'linear-gradient(180deg,#F4F8FD,#EAE2FA 46%,#E9E2FC)', 'light-above' => 'rgba(245,224,254,.9)', 'light-below' => 'rgba(211,189,239,.72)',
            'pane' => 'linear-gradient(180deg,rgba(255,255,255,.94),rgba(245,249,254,.82) 46%,rgba(244,247,255,.78))', 'pane-over' => '#F5F7FF',
            'lit-edge' => '#FFFFFF', 'side-edge' => 'rgba(255,255,255,.9)', 'hair' => 'rgba(19,38,98,.11)', 'hair-strong' => 'rgba(19,38,98,.22)',
            'fill' => 'rgba(19,38,98,.055)', 'fill-strong' => 'rgba(19,38,98,.1)', 'shade' => 'rgba(62,42,159,.42)', 'second-ink' => '#443C79',
            'sand' => '#B34EDB', 'sand-bright' => '#9C39C0', 'sand-text' => '#7B279F', 'before' => '#B86ACC', 'rest' => '#917CA7',
            'good' => '#117961', 'good-fill' => '#D9F2EB', 'back' => '#BB315A', 'back-fill' => '#FCE1E9', 'warning-fill' => '#FBEBC9',
            'lamp' => 'linear-gradient(150deg,#9128D3,#5829B2 48%,#13265E)', 'lamp-glow' => 'rgba(119,37,196,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
        self::NIGHT => [
            'ground' => 'linear-gradient(180deg,#0B1026,#0B0F26 46%,#0E1634)', 'light-above' => 'rgba(214,147,242,.14)', 'light-below' => 'rgba(149,65,212,.22)',
            'pane' => 'linear-gradient(180deg,rgba(95,54,162,.36),rgba(19,39,96,.46) 46%,rgba(17,29,66,.56))', 'pane-over' => '#15234D',
            'lit-edge' => 'rgba(245,221,255,.7)', 'side-edge' => 'rgba(227,214,250,.17)', 'hair' => 'rgba(223,211,241,.12)', 'hair-strong' => 'rgba(223,211,241,.24)',
            'fill' => 'rgba(228,213,250,.07)', 'fill-strong' => 'rgba(228,213,250,.14)', 'shade' => 'rgba(0,0,0,.85)', 'second-ink' => '#D8D1E7',
            'sand' => '#E4B4F7', 'sand-bright' => '#F6E9FD', 'sand-text' => '#EBC8FA', 'before' => '#AB6CBC', 'rest' => '#8F70AA',
            'good' => '#1BC7A5', 'good-fill' => '#134134', 'back' => '#F49DB5', 'back-fill' => '#5B1029', 'warning-fill' => '#223767',
            'lamp' => self::SAND_LAMP, 'lamp-glow' => 'rgba(226,179,246,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
    ];

    /** How far a chosen colour is darkened before white is written on it in an evening pane. */
    private const EVENING_LEAST = 11.0;

    /** The deep green the shop's stages, films and evening panes are built of, in every light; the sand is what is written and lit on it. */
    private const EVENING = [
        'evening-lit' => '#6832AA', 'evening-soft' => '#362B8D', 'evening' => '#14265F', 'evening-ink' => '#13265E', 'evening-deep' => '#091025', 'evening-sand' => '#EAC1FC',
    ];

    private readonly ExperienceContrast $contrast;

    /**
     * @param  array<string, string>  $asked  the palette the look asks for, as the contract names it
     * @param  int|null  $depth  how deep the shop's shadows are; as deep as the garden's own when nothing is said
     */
    public function __construct(private readonly array $asked, private readonly string $light, private readonly ?int $depth = null)
    {
        $this->contrast = new ExperienceContrast();
    }

    /**
     * The palette as it is worn: the garden's colour wherever the look says nothing of its own.
     *
     * @return array<string, string>
     */
    public function worn(): array
    {
        $garden = array_filter(self::ROLES[$this->light], fn (string $role): bool => $this->isUsual($role), ARRAY_FILTER_USE_KEY);

        return array_intersect_key($garden, $this->asked) + $this->asked;
    }

    /**
     * What a page is lit and filled with beyond the palette, by the name its custom property has.
     *
     * @return array<string, string>
     */
    public function lights(): array
    {
        $worn = $this->worn();
        $isNight = $this->light === self::NIGHT;
        $chosen = [];

        if (!$this->isUsual('background')) {
            $chosen['ground'] = $this->groundOf($worn['background']);
        }
        if (!$this->isUsual('accent')) {
            $grounds = [$worn['surface'], $worn['background']];
            $chosen = [
                'light-above' => $isNight ? $this->clear($worn['accent'], 14) : $this->clear($this->mixed($worn['accent'], '#FFFFFF', 55), 70),
                'sand' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::GRAPHICS),
                'sand-bright' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'sand-text' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'lamp-card' => $this->lampOf($worn['accent'], share: 50),
            ] + $chosen;
        }
        if (!$this->isUsual('surface')) {
            [$above, $middle, $below] = array_map(fn (int $share): string => $this->clear($worn['surface'], $share), $isNight ? [62, 72, 80] : [96, 88, 84]);
            $chosen += ['pane' => "linear-gradient(180deg,{$above},{$middle} 46%,{$below})", 'pane-over' => $worn['surface']];
        }
        if (!$this->isUsual('text')) {
            $chosen += ['second-ink' => $this->mixed($worn['text'], $worn['surface'], 18)];
            foreach ($isNight ? ['hair' => 12, 'hair-strong' => 24, 'fill' => 7, 'fill-strong' => 14] : ['hair' => 11, 'hair-strong' => 22, 'fill' => 5, 'fill-strong' => 10] as $name => $share) {
                $chosen[$name] = $this->clear($worn['text'], $share);
            }
        }
        foreach (['success' => 'good', 'error' => 'back', 'warning' => 'warning'] as $role => $name) {
            if (!$this->isUsual($role)) {
                $chosen += [$name => $worn[$role], "{$name}-fill" => $this->mixed($worn['surface'], $worn[$role], 14)];
            }
        }
        if (!$this->isUsual('primary')) {
            $chosen['lamp'] = $this->lampOf($worn['primary'], share: 18);
            $chosen['light-below'] = $isNight ? $this->clear($this->mixed($worn['primary'], '#000000', 45), 24) : $this->clear($this->mixed($worn['primary'], '#FFFFFF', 65), 60);
        } elseif ($isNight && isset($chosen['lamp-card'])) {
            $chosen['lamp'] = $chosen['lamp-card'];
        }
        if (!$this->isUsual('primary') || !$this->isUsual('accent')) {
            $chosen['lamp-glow'] = $this->clear($worn[$isNight ? 'accent' : 'primary'], 34);
        }

        if (!$this->isUsual('highlight')) {
            $ink = $this->contrast->inkOn($worn['highlight']);
            $chosen += ['offer' => $worn['highlight'], 'offer-ink' => $ink, 'highlight-ink' => $ink];
        }

        $usualDepth = ExperienceContract::defaults()['shape']['shadow'];
        if ($this->depth !== null && $this->depth !== $usualDepth) {
            $chosen['shade'] = $this->castAt($this->depth / $usualDepth);
        }

        // An offer is marked in the light of the shop until the look gives the offers a colour of their own.
        return $chosen + self::LIGHTS[$this->light] + [
            'lamp-ink' => $worn['on_primary'], 'lamp-card-ink' => $worn['on_accent'],
            'offer' => 'var(--lk-lamp)', 'offer-ink' => $worn['on_primary'], 'highlight-ink' => '#11265F',
        ];
    }

    /**
     * The evening of the shop, made of the colours it wears by day: a stage is as dark in a light page as in a dark one.
     *
     * @return array<string, string>
     */
    public function evening(): array
    {
        $worn = $this->worn();
        $chosen = [];

        if (!$this->isUsual('primary')) {
            $ink = $this->readable($worn['primary'], on: ['#FFFFFF'], ink: '#000000', least: self::EVENING_LEAST);
            $chosen = [
                'evening-lit' => $this->mixed($ink, '#FFFFFF', 18), 'evening-soft' => $this->mixed($ink, '#FFFFFF', 7), 'evening' => $ink, 'evening-ink' => $ink,
                'evening-deep' => $this->mixed($ink, '#000000', 48),
            ];
        }
        if (!$this->isUsual('accent')) {
            $chosen['evening-sand'] = $this->readable($worn['accent'], on: [($chosen + self::EVENING)['evening-lit']], ink: '#F2F9FC', least: ExperienceContrast::TEXT);
        }

        return $chosen + self::EVENING;
    }

    private function isUsual(string $role): bool
    {
        return ($this->asked[$role] ?? null) === ExperienceContract::defaults()[$this->light][$role];
    }

    /** A page in the merchant's own colour with the same fall of light the garden has. */
    private function groundOf(string $background): string
    {
        $isDark = $this->contrast->inkOn($background) === ExperienceContrast::LIGHT_INK;
        $above = $this->mixed($background, '#FFFFFF', $isDark ? 3 : 30);
        $below = $this->mixed($background, '#000000', $isDark ? 16 : 4);

        return "linear-gradient(180deg,{$above},{$background} 46%,{$below})";
    }

    /** The garden's own shadow, as many times as dark. */
    private function castAt(float $times): string
    {
        return (string) preg_replace_callback('/[\d.]+(?=\)$)/', static fn (array $share): string => (string) round(min(1, (float) $share[0] * $times), 3), self::LIGHTS[$this->light]['shade']);
    }

    /** A lamp in one colour: lit where the light falls on it, itself where it ends. */
    private function lampOf(string $colour, int $share): string
    {
        return sprintf('linear-gradient(150deg,%s,%s 48%%,%s)', $this->mixed($colour, '#FFFFFF', $share), $this->mixed($colour, '#FFFFFF', (int) ($share * .4)), $colour);
    }

    /**
     * A colour brought towards the ink until it can be told from whatever it stands on: a pane, or the page itself.
     *
     * @param  list<string>  $on
     */
    private function readable(string $colour, array $on, string $ink, float $least): string
    {
        for ($share = 0; $share < 100; $share += 10) {
            $brought = $this->mixed($colour, $ink, $share);
            if (min(array_map(fn (string $ground): float => $this->contrast->ratio($brought, $ground), $on)) >= $least) {
                return $brought;
            }
        }

        return $ink;
    }

    private function mixed(string $over, string $color, int $share): string
    {
        return ExperienceStyles::mix(over: $over, color: $color, share: $share);
    }

    private function clear(string $colour, int $share): string
    {
        return 'rgba(' . ExperienceStyles::channels($colour) . ',' . round($share / 100, 2) . ')';
    }
}
