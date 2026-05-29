<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LoggedCloud\CaddyStudio\Models\CaddyGraph;

class DemoGraphSeeder extends Seeder
{
    public function run(): void
    {
        self::seed();
    }

    public static function seed(): void
    {
        if (CaddyGraph::query()->exists()) {
            return;
        }

        CaddyGraph::create([
            'name'      => 'logged.cloud ingress (demo)',
            'is_active' => true,
            'nodes'     => [
                ['id' => 'server', 'type' => 'server',     'position' => ['x' => 40,  'y' => 40],  'settings' => ['listen' => ':443']],

                // Direct route · studio.logged.cloud -> one upstream.
                ['id' => 'r1', 'type' => 'route.host', 'position' => ['x' => 320, 'y' => 40],  'settings' => ['hosts' => 'studio.logged.cloud', 'terminal' => true]],
                ['id' => 'u1', 'type' => 'upstream',   'position' => ['x' => 620, 'y' => 60],  'settings' => ['dial' => '10.0.0.200:8107', 'skip_tls_verify' => false]],

                // Load-balanced route · app.example.com -> two backends.
                ['id' => 'r2',  'type' => 'route.host', 'position' => ['x' => 320, 'y' => 230], 'settings' => ['hosts' => 'app.example.com', 'terminal' => true]],
                ['id' => 'lb',  'type' => 'lb',         'position' => ['x' => 600, 'y' => 240], 'settings' => ['policy' => 'least_conn']],
                ['id' => 'u2',  'type' => 'upstream',   'position' => ['x' => 860, 'y' => 200], 'settings' => ['dial' => '10.0.0.10:80']],
                ['id' => 'u3',  'type' => 'upstream',   'position' => ['x' => 860, 'y' => 320], 'settings' => ['dial' => '10.0.0.11:80']],

                // Redirect route · apex -> www.
                ['id' => 'r3',  'type' => 'route.host', 'position' => ['x' => 320, 'y' => 470], 'settings' => ['hosts' => 'example.com', 'terminal' => true]],
                ['id' => 'rd',  'type' => 'redirect',   'position' => ['x' => 620, 'y' => 480], 'settings' => ['to' => 'https://www.example.com{http.request.uri}', 'status' => '308']],
            ],
            'edges' => [
                ['id' => 'e1', 'from_node' => 'u1', 'from_socket' => 'upstream', 'to_node' => 'r1', 'to_socket' => 'target'],
                ['id' => 'e2', 'from_node' => 'lb', 'from_socket' => 'target',   'to_node' => 'r2', 'to_socket' => 'target'],
                ['id' => 'e3', 'from_node' => 'u2', 'from_socket' => 'upstream', 'to_node' => 'lb', 'to_socket' => 'upstreams'],
                ['id' => 'e4', 'from_node' => 'u3', 'from_socket' => 'upstream', 'to_node' => 'lb', 'to_socket' => 'upstreams'],
                ['id' => 'e5', 'from_node' => 'rd', 'from_socket' => 'target',   'to_node' => 'r3', 'to_socket' => 'target'],
            ],
        ]);
    }
}
