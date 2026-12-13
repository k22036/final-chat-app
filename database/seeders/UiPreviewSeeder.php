<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class UiPreviewSeeder extends Seeder
{
    /**
     * Add repeatable sample conversations for reviewing the chat UI.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('UI preview data can only be seeded outside production.');
        }

        $people = [
            ['key' => 'misaki', 'name' => '佐藤 美咲', 'email' => 'ui-preview-misaki@example.test'],
            ['key' => 'ren', 'name' => '伊藤 蓮', 'email' => 'ui-preview-ren@example.test'],
            ['key' => 'aoi', 'name' => '高橋 葵', 'email' => 'ui-preview-aoi@example.test'],
            ['key' => 'yuto', 'name' => '山本 悠斗', 'email' => 'ui-preview-yuto@example.test'],
            ['key' => 'hikari', 'name' => '田中 ひかり', 'email' => 'ui-preview-hikari@example.test'],
        ];
        $previewEmails = array_column($people, 'email');
        $ownerEmail = env('UI_PREVIEW_OWNER_EMAIL');

        DB::transaction(function () use ($people, $previewEmails, $ownerEmail): void {
            $ownerQuery = User::query()->whereNotIn('email', $previewEmails);

            if ($ownerEmail) {
                $ownerQuery->where('email', $ownerEmail);
            } elseif ($ownerQuery->count() !== 1) {
                throw new RuntimeException(
                    'Set UI_PREVIEW_OWNER_EMAIL when the database has more than one non-preview user.'
                );
            }

            $owner = $ownerQuery->first();

            if (!$owner) {
                throw new RuntimeException('No existing UI preview owner was found.');
            }

            $contacts = [];

            foreach ($people as $person) {
                $contacts[$person['key']] = User::firstOrCreate(
                    ['email' => $person['email']],
                    fn () => [
                        'user_id' => (string) Str::uuid(),
                        'name' => $person['name'],
                        'password' => Hash::make(Str::random(48)),
                        'email_verified_at' => now(),
                    ]
                );
            }

            $conversations = [
                [
                    'contact' => 'misaki',
                    'minutes_ago' => 12,
                    'messages' => [
                        ['from' => 'contact', 'content' => 'おつかれさま！週末のカフェ、楽しみだね ☕'],
                        ['from' => 'owner', 'content' => 'うん、駅前で探してみよう！'],
                        ['from' => 'contact', 'content' => '気になっていたお店を見つけたよ。'],
                        ['from' => 'owner', 'content' => 'いいね、そこにしよう 😊'],
                    ],
                ],
                [
                    'contact' => 'ren',
                    'minutes_ago' => 245,
                    'messages' => [
                        ['from' => 'owner', 'content' => '資料ありがとう！とても助かった。'],
                        ['from' => 'contact', 'content' => 'よかった！次のミーティングで続きを話そう。'],
                        ['from' => 'owner', 'content' => '了解です。来週火曜で大丈夫？'],
                    ],
                ],
                [
                    'contact' => 'aoi',
                    'minutes_ago' => 28 * 60,
                    'messages' => [
                        ['from' => 'contact', 'content' => 'おすすめしてくれた本、読み終わったよ。'],
                        ['from' => 'owner', 'content' => 'どうだった？感想聞きたい！'],
                    ],
                ],
            ];

            foreach ($conversations as $conversation) {
                $contact = $contacts[$conversation['contact']];
                $roomId = (new Room())->getRoomID($owner->toArray(), $contact->toArray());
                $lastUpdated = now()->subMinutes($conversation['minutes_ago']);

                DB::table('roomsManager')->updateOrInsert(
                    ['room_id' => $roomId],
                    fn (bool $exists) => [
                        ...($exists ? [] : ['last_updated' => $lastUpdated]),
                        'name1' => $owner->name,
                        'name2' => $contact->name,
                        'user_id1' => $owner->user_id,
                        'user_id2' => $contact->user_id,
                    ]
                );

                $messageCount = count($conversation['messages']);
                $latestInsertedAt = null;

                foreach ($conversation['messages'] as $index => $message) {
                    $authorId = $message['from'] === 'owner' ? $owner->user_id : $contact->user_id;
                    $createdAt = $lastUpdated->copy()->subMinutes(($messageCount - $index - 1) * 3);
                    $exists = DB::table('rooms')
                        ->where('room_id', $roomId)
                        ->where('created_by', $authorId)
                        ->where('content', $message['content'])
                        ->exists();

                    if (!$exists) {
                        DB::table('rooms')->insert([
                            'room_id' => $roomId,
                            'content' => $message['content'],
                            'created_by' => $authorId,
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);
                        $latestInsertedAt = $createdAt;
                    }
                }

                if ($latestInsertedAt !== null) {
                    DB::table('roomsManager')
                        ->where('room_id', $roomId)
                        ->where('last_updated', '<', $latestInsertedAt)
                        ->update(['last_updated' => $latestInsertedAt]);
                }
            }
        });
    }
}
