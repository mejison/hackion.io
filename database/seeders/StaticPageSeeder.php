<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Seeder;

class StaticPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bodyDummy = <<<'HTML'
<h3>Duis aute irure dolor</h3>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do Highlighted word eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
    aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non link proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo
    enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet,
    consectetur, adipisci velit, sed quia non numquam eius modi tempora.</p>
<h4>Excepteur sint minim</h4>
<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo
    enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet,
    consectetur, adipisci velit, sed quia non numquam eius modi tempora.</p>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do Highlighted word eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
    aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non link proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
<ol>
    <li>Lorem ipsum dolor sit amet ipsum aspernatur </li>
    <li>Duis aute irure dolor minim aute voluptate velit esse</li>
    <li>Ut enim ad minim veniam enim aspernatur aut odit aut</li>
    <li>Sed do eiusmod tempor incidid minim veniam</li>
    <li>Excepteur sint minim veniam occaecat cupidat</li>
    <li>Ut enim ad minim veniam enim</li>
</ol>
<h4>Lorem ipsum dolor sit amet</h4>
<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo
    enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet,
    consectetur, adipisci velit, sed quia non numquam eius modi tempora.</p>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do Highlighted word eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
    aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non link proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
<h4>Cconsectetur adipiscing elit</h4>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do Highlighted word eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
    aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non link proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do Highlighted word eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
    aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non link proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
<ul>
    <li>Lorem ipsum dolor sit amet ipsum aspernatur </li>
    <li>Duis aute irure dolor minim aute voluptate velit esse</li>
    <li>Ut enim ad minim veniam enim aspernatur aut odit aut</li>
    <li>Sed do eiusmod tempor incidid minim veniam</li>
    <li>Excepteur sint minim veniam occaecat cupidat</li>
    <li>Ut enim ad minim veniam enim</li>
</ul>
HTML;

        StaticPage::create([
            'title' => 'Legal',
            'slug' => 'legal',
            'body' => $bodyDummy,
        ]);

        StaticPage::create([
            'title' => 'Privacy',
            'slug' => 'privacy',
            'body' => $bodyDummy,
        ]);
    }
}
