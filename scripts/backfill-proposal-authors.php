<?php
// Production-only, explicit, idempotent backfill. No document/name output.
require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (config('app.env') !== 'production' || config('app.url') !== 'https://base.lookin.team') {
    throw new RuntimeException('Unexpected target');
}
$apply = in_array('--apply', $argv, true);
$db = \Illuminate\Support\Facades\DB::class;
$report = $db::transaction(function () use ($apply, $db) {
    $report = ['snapshot_exists' => 0, 'updated' => 0, 'missing_user' => 0, 'invalid_original' => 0];
    $rows = $db::table('lookin_publication_proposals')->lockForUpdate()->get(['id', 'author_id', 'original']);
    $names = \BookStack\Users\Models\User::whereIn('id', $rows->pluck('author_id'))->pluck('name', 'id');
    foreach ($rows as $row) {
        $original = json_decode($row->original, true);
        if (!is_array($original)) { $report['invalid_original']++; continue; }
        if (is_string($original['_author_name'] ?? null) && trim($original['_author_name']) !== '') {
            $report['snapshot_exists']++; continue;
        }
        $name = $names[$row->author_id] ?? null;
        if (!is_string($name) || trim($name) === '') { $report['missing_user']++; continue; }
        $original['_author_name'] = $name;
        if ($apply) {
            $db::table('lookin_publication_proposals')->where('id', $row->id)
                ->update(['original' => json_encode($original, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
        }
        $report['updated']++;
    }
    return $report;
});
echo json_encode(['applied' => $apply, 'counts' => $report]);
