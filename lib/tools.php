<?php
declare(strict_types=1);

// Read-only tools Gemini may call. Users, orders, friends and blocks are deliberately NOT exposed.

function tool_declarations(): array
{
    $str = fn(string $d) => ['type' => 'string', 'description' => $d];
    $int = fn(string $d) => ['type' => 'integer', 'description' => $d];
    $fn  = fn(string $name, string $desc, array $props, array $req = []) => [
        'name' => $name,
        'description' => $desc,
        'parameters' => ['type' => 'object', 'properties' => $props] + ($req ? ['required' => $req] : []),
    ];

    return [
        $fn('find_teams', 'Search teams by name and/or game.', [
            'name' => $str('Part of the team name'),
            'game' => $str('Part of the game name, e.g. "Counter-Strike"'),
            'limit' => $int('Max rows, default 10'),
        ]),
        $fn('get_team_roster', 'Current players of a team.', [
            'team' => $str('Team name (partial match)'),
        ], ['team']),
        $fn('find_players', 'Search players by username or real name; includes current team.', [
            'query' => $str('Username or name'),
        ], ['query']),
        $fn('get_matches', 'Matches, newest first. Filter by team and/or tournament. No scores are stored.', [
            'team' => $str('Team name (partial match)'),
            'tournament' => $str('Tournament title (partial match)'),
            'limit' => $int('Max rows, default 10'),
        ]),
        $fn('get_tournaments', 'Tournaments with dates, location and prize.', [
            'game' => $str('Part of the game name'),
            'status' => ['type' => 'string', 'enum' => ['upcoming', 'ongoing', 'finished', 'any']],
            'limit' => $int('Max rows, default 10'),
        ]),
        $fn('get_news', 'Latest news articles, optionally for one game.', [
            'game' => $str('Part of the game name'),
            'limit' => $int('Max rows, default 5'),
        ]),
        $fn('find_products', 'Shop products (merch) with price and categories.', [
            'query' => $str('Part of the product title'),
            'category' => $str('Part of the category name'),
            'max_price' => ['type' => 'number', 'description' => 'Maximum price'],
        ]),
    ];
}

function run_tool(PDO $db, string $name, array $a): array
{
    $like  = fn(string $k) => '%' . trim((string)($a[$k] ?? '')) . '%';
    $limit = fn(int $def) => max(1, min(25, (int)($a['limit'] ?? $def)));
    $q = function (string $sql, array $params) use ($db): array {
        $st = $db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    };

    switch ($name) {
        case 'find_teams':
            return $q("SELECT t.name, g.name AS game, t.country, t.created_at, t.finished_at
                       FROM teams t JOIN games g USING (game_id)
                       WHERE t.name LIKE ? AND g.name LIKE ?
                       ORDER BY t.name LIMIT {$limit(10)}", [$like('name'), $like('game')]);

        case 'get_team_roster':
            return $q("SELECT t.name AS team, p.username, p.first_name, p.last_name, pt.joined_at
                       FROM player_team pt
                       JOIN players p USING (player_id)
                       JOIN teams t USING (team_id)
                       WHERE t.name LIKE ? AND (pt.left_at IS NULL OR pt.left_at > CURDATE())
                       ORDER BY t.name, pt.joined_at LIMIT 25", [$like('team')]);

        case 'find_players':
            return $q("SELECT p.username, p.first_name, p.last_name,
                         (SELECT t.name FROM player_team pt JOIN teams t USING (team_id)
                          WHERE pt.player_id = p.player_id AND pt.left_at IS NULL
                          ORDER BY pt.joined_at DESC LIMIT 1) AS current_team
                       FROM players p
                       WHERE p.username LIKE ? OR CONCAT(p.first_name, ' ', p.last_name) LIKE ?
                       LIMIT 10", [$like('query'), $like('query')]);

        case 'get_matches':
            return $q("SELECT m.match_id, tr.title AS tournament, ta.name AS team_a, tb.name AS team_b,
                         (SELECT MIN(ml.played_at) FROM match_lineups ml WHERE ml.match_id = m.match_id) AS played_at,
                         m.video_id
                       FROM matches m
                       JOIN tournaments tr USING (tournament_id)
                       JOIN teams ta ON ta.team_id = m.team_a_id
                       JOIN teams tb ON tb.team_id = m.team_b_id
                       WHERE (ta.name LIKE ? OR tb.name LIKE ?) AND tr.title LIKE ?
                       ORDER BY played_at DESC, m.match_id DESC LIMIT {$limit(10)}",
                [$like('team'), $like('team'), $like('tournament')]);

        case 'get_tournaments':
            $cond = [
                'upcoming' => 'tr.started_at > CURDATE()',
                'ongoing'  => 'tr.started_at <= CURDATE() AND (tr.finished_at IS NULL OR tr.finished_at >= CURDATE())',
                'finished' => 'tr.finished_at < CURDATE()',
            ][$a['status'] ?? 'any'] ?? '1=1'; // whitelisted SQL only
            return $q("SELECT tr.title, g.name AS game, tr.location, tr.started_at, tr.finished_at, tr.prize
                       FROM tournaments tr JOIN games g USING (game_id)
                       WHERE g.name LIKE ? AND $cond
                       ORDER BY tr.started_at DESC LIMIT {$limit(10)}", [$like('game')]);

        case 'get_news':
            return $q("SELECT n.title, LEFT(n.description, 400) AS summary, n.source_path, n.created_at, g.name AS game
                       FROM news n LEFT JOIN games g USING (game_id)
                       WHERE COALESCE(g.name, '') LIKE ?
                       ORDER BY n.created_at DESC LIMIT {$limit(5)}", [$like('game')]);

        case 'find_products':
            return $q("SELECT p.title, p.price, GROUP_CONCAT(c.title SEPARATOR ', ') AS categories
                       FROM products p
                       LEFT JOIN product_category_match pcm USING (product_id)
                       LEFT JOIN product_categories c USING (category_id)
                       WHERE p.title LIKE ? AND p.price <= ?
                       GROUP BY p.product_id
                       HAVING COALESCE(categories, '') LIKE ?
                       ORDER BY p.price LIMIT 15",
                [$like('query'), (float)($a['max_price'] ?? 9999.99), $like('category')]);
    }
    throw new InvalidArgumentException("Unknown tool: $name");
}
