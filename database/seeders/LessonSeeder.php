<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\Section;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Section::query()->each(function (Section $section) {
            $q = 2;
            for ($i = 0; $i < $q; $i++) {
                $type = ['video', 'text'][rand(0, 1)];
                if ($i + 1 === $q) {
                    //                    $type = 'quiz';
                }

                $attributes = [
                    'module_id' => $section->module_id,
                    'section_id' => $section->id,
                    'type' => $type,
                    'description' => $this->description(),
                ];

                if ($type == 'video') {
                    $attributes['video_url'] = 'https://player.vimeo.com/video/347119375?h=1699409fe2&color=ef2200&byline=0&portrait=0';
                }

                $lesson = Lesson::factory()->create($attributes);

                if ($type == 'quiz') {
                    $j = rand(3, 6);
                    for ($k = 0; $k <= $j; $k++) {
                        Question::factory()->create([
                            'lesson_id' => $lesson->id,
                            'type' => 'fill_in',
                            'pos' => ($k + 1) * 10,
                            'details' => $this->questionDetails(),
                            'question' => 'The permission to assign in octal will be _input_0_, so that the owner can _input_1_
                            and _input_2_, the groups can _input_3_ and others can both _input_4_ and _input_5_ the file.',
                            'answer' => [
                                [1, 'one'],
                                [2],
                                [3],
                                [4],
                                [5],
                                [6],
                            ],
                        ]);
                    }
                }
            }
        });
    }

    private function description(): string
    {
        return <<<'HTML'
<h3>Excepteur voluptate</h3>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur consectetur enim eget semper suscipit. Nunc hendrerit metus at odio tempus rhoncus. Vivamus leo nibh, fringilla id purus eget, scelerisque vehicula sem. Nulla et est molestie, ullamcorper ante in, porta sem. Nulla eu urna ut velit tincidunt scelerisque. Ut placerat viverra elit eget aliquet. Etiam auctor nisi eget lectus convallis, sit amet luctus erat dictum. Suspendisse potenti. Nullam volutpat et nunc sed fringilla. Ut imperdiet ante eget ligula tincidunt suscipit. Nunc facilisis maximus posuere. Praesent quis nisi auctor, laoreet elit a, pellentesque tellus. Maecenas a imperdiet massa. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
								<p>Mauris suscipit, erat vel vulputate aliquet, neque ex pretium magna, sed sagittis magna augue eu tortor. Integer tempor massa ligula, ut consequat ex malesuada non. Maecenas laoreet arcu vel nisl gravida varius. Morbi hendrerit non erat sit amet aliquam. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. </p>

								<h4>Sed do eiusmod exercitation ullamco tempor incidid</h4>
								<p>Curabitur suscipit facilisis nulla vel suscipit. Cras tristique, urna mattis ultrices feugiat, tortor orci pretium lorem, a vestibulum ex dolor sit amet lacus. Donec in viverra felis. Vestibulum eu pretium odio. Maecenas maximus porta varius. Etiam eu laoreet massa. Nulla pretium dolor sed turpis ullamcorper, in dictum ligula consectetur. </p>
								<ul>
									<li><strong>Lorem ipsum</strong> dolor sit amet ipsum</li>
									<li><strong>Duis aute</strong> irure dolor minim aute voluptate velit esse</li>
									<li><strong>Ut enim ad minim</strong> veniam enim exercitation ullamco</li>
									<li><strong>Sed do eiusmod exercitation</strong> ullamco tempor incidid</li>
									<li><strong>Excepteur sint</strong> occaecat cupidat proident, sunt</li>
								</ul>
								<p>If you're looking to embark on a rewarding career in cybersecurity, there's no better
									time than now to enroll in an Academy that specializes in cyber skills training.</p>

								<h4>Sed do eiusmod exercitation</h4>
								<p> Donec in velit ornare, sodales nisi non, dignissim ligula. Curabitur sagittis nisl eget ultricies varius. Etiam tristique nulla sit amet ullamcorper facilisis. Nunc sed risus vel elit scelerisque blandit eget nec felis. Mauris ullamcorper volutpat malesuada. Ut semper accumsan turpis ac vestibulum. Morbi at pretium lorem. Curabitur rhoncus felis auctor tempus consequat. Nulla feugiat porta magna, eu faucibus elit finibus vel. Duis felis mi, fermentum vitae mi non, sodales efficitur erat. Cras feugiat justo vitae facilisis mattis.</p>

								<p>Aliquam mattis, nisl id porta tempus, nisi justo ullamcorper dui, euismod feugiat mauris massa non tellus. Integer consectetur nibh et nibh aliquet tempor. Ut vehicula mi odio, at cursus sapien sagittis id. Nam id pulvinar lorem, non maximus est. Duis at sapien vel risus condimentum egestas dictum faucibus dui. Praesent nec mauris sit amet quam sodales maximus vel a dui. Nunc non elit at enim vehicula rutrum placerat eget libero. Aliquam scelerisque, urna vel mattis consectetur, magna mi vestibulum odio, quis rhoncus ex lacus at metus. Donec luctus enim nibh. Phasellus cursus nisl libero, sit amet fringilla eros lacinia sit amet. Ut feugiat urna et sapien consequat elementum. </p>

								<h4>Ut enim ad minim</h4>
								<p>Fusce nec ornare augue. Quisque sit amet ex dapibus, lacinia lectus id, tempor nulla. Donec congue feugiat tortor, et accumsan lectus consectetur id. Nunc malesuada magna velit, sit amet dignissim diam molestie vel. In non dui ut leo ultrices egestas. Ut sed efficitur velit, sed gravida risus. Proin augue est, fringilla sed justo eget, maximus sollicitudin odio. Fusce gravida, risus ac pellentesque tempor, nisl nibh porttitor odio, dignissim volutpat leo risus vitae sapien. Maecenas convallis arcu nec sapien finibus iaculis. </p>
HTML;
    }

    private function questionDetails(): string
    {
        return <<<'HTML'
<pre><code class="language-bash">> ls -l
.rw--w-r-x testuser testuser 0 B Wed Jul 23 16:32:58 2023 file

home/testuser/Desktop/academy/johndoe
</code></pre>
HTML;
    }
}
