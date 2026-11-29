<?php

declare(strict_types=1);

namespace Sunnysideup\SearchSimpleSmart\Tasks;

use Override;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Sunnysideup\SearchSimpleSmart\Api\ExportKeywordList;

class SearchEngineCreateKeywordJS extends SearchEngineBaseTask
{
    /**
     * title of the task.
     *
     * @var string
     */
    protected string $title = 'Update Keyword Javascript List';

    /**
     * description of the task.
     *
     * @var string
     */
    protected static string $description = 'This list is used for the autocomplete function.';

    /**
     * Set a custom url segment (to follow dev/tasks/).
     *
     * @config
     *
     * @var string
     */
    protected static string $commandName = 'searchenginecreatekeywordjs';

    /**
     * this function runs the SearchEngineRemoveAll task.
     */
    #[Override]
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $this->polyOutput = $output;
        $this->runStart($input);
        $outcome = ExportKeywordList::export_keyword_list();
        $this->flushNow($outcome, 'created');
        $this->runEnd();
        return Command::SUCCESS;
    }
}
