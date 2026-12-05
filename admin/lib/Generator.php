<?php

declare(strict_types=1);

/**
 * @version    2.0.0
 * @package    Fill It Up (for WordPress)
 * @author     Nuevvo Webware P.C. - https://nuevvo.com
 * @copyright  Copyright (c) 2010 - 2026 Nuevvo Webware P.C. All rights reserved.
 * @license    GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class FillItUpGenerator
{
    /** @var array<int, string> */
    private array $firstNames = [
        'Alex', 'Jordan', 'Taylor', 'Morgan', 'Casey', 'Riley', 'Elena', 'Marcus',
        'Sofia', 'Lucas', 'Chloe', 'Liam', 'Maya', 'Noah', 'Aria', 'Ethan',
        'Nora', 'Julian', 'Clara', 'Leo', 'Hannah', 'Owen', 'Zoe', 'Victor',
        'Iris', 'Daniel', 'Sienna', 'Gabriel', 'Alice', 'Sebastian', 'Eva', 'Mateo',
    ];

    /** @var array<int, string> */
    private array $lastNames = [
        'Andersen', 'Bennett', 'Carter', 'Delgado', 'Ellis', 'Ferreira', 'Grant', 'Hayes',
        'Ivanov', 'Jensen', 'Keller', 'Laurent', 'Mercer', 'Novak', 'Olsen', 'Patel',
        'Quinn', 'Richter', 'Santos', 'Turner', 'Vargas', 'Walker', 'Xu', 'Young',
        'Zimmerman', 'Papadopoulos', 'Moreau', 'Rossi', 'Nakamura', 'Lindqvist',
    ];

    /** @var array<int, string> */
    private array $titleAdjectives = [
        'Modern', 'Essential', 'Practical', 'Hidden', 'Creative', 'Sustainable',
        'Dynamic', 'Minimalist', 'Bold', 'Timeless', 'Digital', 'Everyday',
        'Future', 'Curious', 'Balanced', 'Rapid', 'Smart', 'Global',
    ];

    /** @var array<int, string> */
    private array $titleNouns = [
        'Architecture', 'Workflows', 'Strategies', 'Perspectives', 'Design Systems',
        'Experiences', 'Insights', 'Patterns', 'Foundations', 'Craftsmanship',
        'Innovations', 'Journeys', 'Ecosystems', 'Storytelling', 'Performance',
        'Communities', 'Interfaces', 'Trends',
    ];

    /** @var array<int, string> */
    private array $titleVerbs = [
        'Shaping', 'Rethinking', 'Building', 'Exploring', 'Mastering',
        'Transforming', 'Designing', 'Understanding', 'Navigating', 'Accelerating',
    ];

    /** @var array<int, string> */
    private array $words = [
        'design', 'system', 'content', 'modern', 'platform', 'editorial', 'digital',
        'clarity', 'structure', 'performance', 'interface', 'layout', 'typography',
        'responsive', 'experience', 'framework', 'modular', 'scalable', 'workflow',
        'craft', 'strategy', 'audience', 'story', 'context', 'visual', 'balance',
        'contrast', 'rhythm', 'speed', 'accessibility', 'standards', 'prototype',
        'iteration', 'feedback', 'research', 'discovery', 'creative', 'practical',
        'reliable', 'flexible', 'lightweight', 'seamless', 'focused', 'coherent',
        'architecture', 'component', 'pattern', 'solution', 'insight', 'perspective',
        'beyond', 'within', 'through', 'across', 'toward', 'between', 'around',
    ];

    /** @var array<int, string> */
    private array $emailDomains = [
        'example.com', 'example.org', 'example.net',
    ];

    public function title(): string
    {
        $pattern = random_int(1, 3);
        $adj = $this->pick($this->titleAdjectives);
        $noun = $this->pick($this->titleNouns);
        $verb = $this->pick($this->titleVerbs);

        switch ($pattern) {
            case 1:
                return sprintf('%s %s for %s Teams', $verb, $noun, $adj);
            case 2:
                return sprintf('The %s Guide to %s %s', $adj, $verb, $noun);
            default:
                return sprintf('%s %s: %s New %s', $adj, $noun, $verb, $this->pick($this->titleNouns));
        }
    }

    public function sentence(int $minWords = 8, int $maxWords = 16): string
    {
        $count = random_int($minWords, max($minWords, $maxWords));
        $picked = [];
        for ($i = 0; $i < $count; $i++) {
            $picked[] = $this->pick($this->words);
        }
        $picked[0] = ucfirst($picked[0]);

        return implode(' ', $picked) . '.';
    }

    /**
     * @return array<int, string>
     */
    public function paragraphs(int $count = 3): array
    {
        $paragraphs = [];
        for ($i = 0; $i < $count; $i++) {
            $sentenceCount = random_int(3, 5);
            $sentences = [];
            for ($j = 0; $j < $sentenceCount; $j++) {
                $sentences[] = $this->sentence(9, 18);
            }
            $paragraphs[] = implode(' ', $sentences);
        }

        return $paragraphs;
    }

    /**
     * @return array{first_name: string, last_name: string, full_name: string, username: string, email: string, password: string}
     */
    public function person(): array
    {
        $first = $this->pick($this->firstNames);
        $last = $this->pick($this->lastNames);
        $suffix = (string) random_int(100, 9999);
        $slugFirst = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $first));
        $slugLast = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $last));
        $username = $slugFirst . '.' . $slugLast . $suffix;
        $email = $username . '@' . $this->pick($this->emailDomains);

        return [
            'first_name' => $first,
            'last_name' => $last,
            'full_name' => $first . ' ' . $last,
            'username' => $username,
            'email' => $email,
            'password' => wp_generate_password(16, true, false),
        ];
    }

    /**
     * Fetch a generated portrait from this-person-does-not-exist.com.
     *
     * @return array{body: string, filename: string, mime_type: string}|null
     */
    public function fetchAvatar(): ?array
    {
        $endpoint = add_query_arg(
            [
                'time' => (string) time() . (string) random_int(10, 99),
                'gender' => 'all',
                'age' => 'all',
                'etnic' => 'all',
            ],
            'https://this-person-does-not-exist.com/new'
        );

        $response = wp_remote_get($endpoint, ['timeout' => 15]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return null;
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);
        if (!is_array($data) || empty($data['src'])) {
            return null;
        }

        $src = (string) $data['src'];
        if (strpos($src, 'http') !== 0) {
            $src = 'https://this-person-does-not-exist.com/' . ltrim($src, '/');
        }

        $imageResponse = wp_remote_get($src, ['timeout' => 15]);
        if (is_wp_error($imageResponse) || wp_remote_retrieve_response_code($imageResponse) !== 200) {
            return null;
        }

        $body = wp_remote_retrieve_body($imageResponse);
        if ($body === '') {
            return null;
        }

        $filename = !empty($data['name']) ? sanitize_file_name((string) $data['name']) : 'avatar-' . uniqid() . '.jpg';

        return [
            'body' => $body,
            'filename' => $filename,
            'mime_type' => 'image/jpeg',
        ];
    }

    /**
     * @param array<int, string> $items
     */
    private function pick(array $items): string
    {
        return $items[array_rand($items)];
    }
}
