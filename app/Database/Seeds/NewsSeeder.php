<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $this->db->transStart();
        if (!$this->db->table('users')->where('username', 'dhruva')->countAllResults()) {
            $this->db->table('users')->insert([
                'username' => 'dhruva',
                'password_hash' => password_hash('News@1234', PASSWORD_DEFAULT),
            ]);
        }
        // These fictional sample stories are used to demonstrate the app.
        $stories = [
            ['Students join a weekend trail run', 'Sports', 'Students took part in a friendly run along a woodland trail.', 'A weekend trail run brought students together for an outdoor sports activity. The group followed a marked path through the woods.\n\nThe runners took regular breaks and finished the route together.', 'sports.jpg', 'Woodland trail used to illustrate the sample running story'],
            ['Photography exhibition showcases student work', 'Entertainment', 'The college arts club displayed photographs taken by students.', 'The college arts club organised a small photography exhibition. Students presented portraits and photographs of everyday life.\n\nThe exhibition gave new photographers a chance to share their work and discuss their ideas.', 'music.jpg', 'A photographer holding a camera'],
            ['Travellers explore city landmarks', 'Across the World', 'Walking tours help visitors learn about the history of a city.', 'Visitors joined a guided walking tour to explore landmarks and public spaces. Local guides explained the stories behind the buildings and streets.\n\nThe tour also encouraged visitors to use public transport and keep shared spaces clean.', 'world.jpg', 'Eiffel Tower and surrounding buildings in Paris'],
            ['Walking club plans a mountain hike', 'Sports', 'Members of a walking club are preparing for a guided mountain hike.', 'Members of a walking club are preparing for a guided hike in the mountains. The group is learning about the route and practising on shorter walks.\n\nThe organisers have asked everyone to carry water, wear suitable shoes and stay with the group.', 'running.jpg', 'Mountain landscape illustrating the planned hike'],
        ];
        foreach ($stories as $story) {
            if (!$this->db->table('articles')->where('title', $story[0])->countAllResults()) {
                $this->db->table('articles')->insert([
                    'title' => $story[0], 'category' => $story[1], 'summary' => $story[2],
                    'body' => str_replace('\n', "\n", $story[3]), 'image' => $story[4],
                    'image_alt' => $story[5], 'published_at' => '2026-12-11',
                ]);
            }
        }
        $this->db->transComplete();
    }
}
