<?php
/**
 * Matches, tournaments and teams: shared queries and display helpers.
 *
 * The schema stores no match times or scores. A match's day is the earliest
 * match_lineups.played_at for it, and that also gives its status:
 *   before today -> finished,  today -> live,  after today -> upcoming.
 */

/**
 * Matches with their tournament, game, both teams and day.
 * $where is a list of SQL conditions over the columns below (x.*), joined with AND.
 */
function fetch_matches(PDO $pdo, array $where = [], array $params = [], string $orderBy = 'x.played_at DESC, x.match_id DESC', int $limit = 0): array
{
    $sql = 'SELECT x.* FROM ' . match_rows_sql() . ' x';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= " ORDER BY $orderBy";
    if ($limit > 0) {
        $sql .= ' LIMIT ' . $limit;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Derived table with one row per match (the x.* columns of fetch_matches()). */
function match_rows_sql(): string
{
    return "(SELECT m.match_id, m.video_id, m.tournament_id, tr.title AS tournament,
                    tr.location, tr.finished_at AS tournament_finished_at, g.game_id, g.name AS game,
                    m.team_a_id, ta.name AS team_a, m.team_b_id, tb.name AS team_b,
                    (SELECT MIN(ml.played_at) FROM match_lineups ml WHERE ml.match_id = m.match_id) AS played_at
             FROM matches m
             JOIN tournaments tr ON tr.tournament_id = m.tournament_id
             JOIN games g ON g.game_id = tr.game_id
             JOIN teams ta ON ta.team_id = m.team_a_id
             JOIN teams tb ON tb.team_id = m.team_b_id)";
}

/**
 * Highlight clips with their match (h.* plus the x.* columns of fetch_matches()).
 * $where may use both h.* (highlight_id, title, description, video_id) and x.* columns.
 */
function fetch_highlights(PDO $pdo, array $where = [], array $params = [], string $orderBy = 'x.played_at DESC, h.highlight_id DESC', int $limit = 0): array
{
    $sql = 'SELECT h.highlight_id, h.title, h.description, h.video_id AS clip_video_id, x.*
            FROM highlights h JOIN ' . match_rows_sql() . ' x ON x.match_id = h.match_id';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= " ORDER BY $orderBy";
    if ($limit > 0) {
        $sql .= ' LIMIT ' . $limit;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** 'finished', 'live' or 'upcoming' for a match day (null = not scheduled yet). */
function match_status(?string $playedAt): string
{
    if ($playedAt === null) {
        return 'upcoming';
    }
    $today = date('Y-m-d');
    return $playedAt < $today ? 'finished' : ($playedAt === $today ? 'live' : 'upcoming');
}

/** 'finished', 'live' or 'upcoming' for a tournament row. */
function tournament_status(array $tournament): string
{
    $today = date('Y-m-d');
    if ($tournament['started_at'] > $today) {
        return 'upcoming';
    }
    if ($tournament['finished_at'] !== null && $tournament['finished_at'] < $today) {
        return 'finished';
    }
    return 'live';
}

/** The coloured status tag used on cards. */
function status_tag(string $status, string $extra = ''): string
{
    $labels = ['live' => 'LIVE', 'upcoming' => 'Upcoming', 'finished' => 'Finished'];
    $class = ['live' => 'tag rd', 'upcoming' => 'tag', 'finished' => 'tag pu'][$status] ?? 'tag';
    $dot = $status === 'live' ? '<span class="dot"></span> ' : '';
    return '<span class="' . $class . '">' . $dot . $labels[$status]
        . ($extra !== '' ? ' · ' . htmlspecialchars($extra) : '') . '</span>';
}

/** "Today", "Tomorrow", "In 5 days", "Yesterday", "3 days ago"... for a Y-m-d date. */
function relative_day(?string $date): string
{
    if ($date === null) {
        return 'Date to be announced';
    }
    $days = (int) (new DateTimeImmutable(date('Y-m-d')))->diff(new DateTimeImmutable($date))->format('%r%a');
    return match (true) {
        $days === 0 => 'Today',
        $days === 1 => 'Tomorrow',
        $days === -1 => 'Yesterday',
        $days > 1 => "In $days days",
        default => abs($days) . ' days ago',
    };
}

/** Whole days from today until a Y-m-d date (0 when it is today or past). */
function days_until(string $date): int
{
    $days = (int) (new DateTimeImmutable(date('Y-m-d')))->diff(new DateTimeImmutable($date))->format('%r%a');
    return max(0, $days);
}

/** Two-letter crest text for a team name: "Nordic Wolves" -> "NW", "Fnatic" -> "FN". */
function team_initials(string $name): string
{
    $words = preg_split('/\s+/', trim($name)) ?: [''];
    $letters = count($words) > 1
        ? mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1)
        : mb_substr($words[0], 0, 2);
    return mb_strtoupper($letters);
}

/** One of the site's four card gradients, picked by a number so neighbours differ. */
function card_gradient(int $n): string
{
    $gradients = [
        'linear-gradient(135deg,#B58AFF,#00BFFF)',
        'linear-gradient(135deg,#0a3d66,#00BFFF)',
        'linear-gradient(135deg,#3b2a63,#B58AFF)',
        'linear-gradient(135deg,var(--panel2),#B58AFF)',
    ];
    return $gradients[$n % count($gradients)];
}

/** Country name for a two-letter code ("SE" -> "Sweden"), or the code itself. */
function country_name(?string $code): string
{
    if ($code === null || $code === '') {
        return '';
    }
    if (class_exists('Locale')) {
        $name = Locale::getDisplayRegion('-' . $code, 'en');
        if ($name !== '' && $name !== $code) {
            return $name;
        }
    }
    return $code;
}

/** Language name for a two-letter code ("uk" -> "Ukrainian"), or the code itself. */
function language_name(?string $code): string
{
    if ($code === null || $code === '') {
        return '';
    }
    if (class_exists('Locale')) {
        $name = Locale::getDisplayLanguage($code, 'en');
        if ($name !== '' && $name !== $code) {
            return $name;
        }
    }
    return $code;
}
