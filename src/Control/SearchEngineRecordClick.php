<?php

namespace Sunnysideup\SearchSimpleSmart\Control;

use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Control\HTTPRequest;
use Sunnysideup\SearchSimpleSmart\Model\SearchEngineDataObject;
use Sunnysideup\SearchSimpleSmart\Model\SearchEngineSearchRecordHistory;

class SearchEngineRecordClick extends Controller
{
    private static $allowed_actions = [
        'add' => true,
    ];

    /**
     * record the click that the user chooses from the search results.
     *
     * @return string
     */
    public function add(HTTPRequest $request)
    {
        $itemID = (int) $request->param('ID');
        if ($itemID !== 0) {
            $item = SearchEngineDataObject::get()->byID($itemID);
            if ($item) {
                $sourceObject = $item->SourceObject();
                if ($sourceObject && $sourceObject->hasMethod('Link') && $sourceObject->Link()) {
                    SearchEngineSearchRecordHistory::register_click($item);

                    return $this->redirect($sourceObject->Link());
                }
            }
        }

        // only ever redirect to this site: anything else would be an open redirect.
        $url = $request->getVar('finaldestination');
        if (! is_string($url) || $url === '' || ! Director::is_site_url($url)) {
            $url = '404';
        }

        return $this->redirect(Director::absoluteURL($url));
    }
}
