<?php

namespace Sunnysideup\SearchSimpleSmart\Control;

use Page;
use SilverStripe\Control\Controller;
use SilverStripe\Core\Convert;
use Sunnysideup\SearchSimpleSmart\Core\SearchEngineCoreSearchMachine;

class TestKeywordSearch extends Controller
{
    private static $url_segment = 'tests/testkeywordsearch';

    private static $allowed_actions = [
        'index' => 'ADMIN',
    ];

    public function index()
    {
        if (! empty($_GET['q']) && is_string($_GET['q'])) {
            $keywords = $_GET['q'];
        } else {
            $page = Page::get()->orderBy('RAND()')->first();
            $keywords = strtok($page->Title, ' ');
        }

        echo '<h2>search for (?q=...): ' . Convert::raw2xml($keywords) . '</h2>';
        $obj = (SearchEngineCoreSearchMachine::create());
        $searchList = $obj
            ->setDebug(true)
            ->run($keywords)
        ;
        print_r($obj->getDebugString());
        echo '---------';
        echo '<h2>Result Count</h2>';
        // var_dump($keywords);
        var_dump($searchList->Count());
        echo '<h2>Results</h2>';
        foreach ($searchList as $item) {
            echo '<li>' . Convert::raw2xml((string) $item->title) . ' - ' . (int) $item->ID . '</li>';
        }
    }
}
