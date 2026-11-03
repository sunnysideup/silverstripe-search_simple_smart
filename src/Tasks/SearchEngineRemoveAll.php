<?php

namespace Sunnysideup\SearchSimpleSmart\Tasks;

use Override;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use SilverStripe\PolyExecution\PolyOutput;
use SilverStripe\Core\Config\Config;
use SilverStripe\ORM\DB;

class SearchEngineRemoveAll extends SearchEngineBaseTask
{
    /**
     * Title of the task.
     *
     * @var string
     */
    protected string $title = 'Remove All Search Engine Index Data';

    /**
     * Description of the task.
     *
     * @var string
     */
    protected static string $description = 'Careful - remove all the search engine index data.';

    /**
     * Set a custom url segment (to follow dev/tasks/).
     *
     * @config
     *
     * @var string
     */
    protected static string $commandName = 'searchengineremoveall';

    /**
     * list of all model tables.
     *
     * @var array
     */
    private static $index_tables = [
        'SearchEngineDataObject',
        'SearchEngineDataObjectToBeIndexed',
        'SearchEngineFullContent',
        'SearchEngineKeyword',
        'SearchEngineKeyword_SearchEngineDataObjects_Level1',
        'SearchEngineDataObject_SearchEngineKeywords_Level2',
    ];

    private static $search_history_tables = [
        'SearchEngineSearchRecord',
        'SearchEngineSearchRecordHistory',
        'SearchEngineSearchRecord_SearchEngineKeywords',
    ];

    #[Override]
    public function getOptions(): array
    {
        return array_merge(parent::getOptions(), [
            new InputOption('i-am-sure', null, InputOption::VALUE_NONE, 'Confirm removal of search engine data'),
        ]);
    }

    /**
     * this function runs the SearchEngineRemoveAll task.
     */
    #[Override]
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $this->polyOutput = $output;
        $this->runStart($input);
        $iAmSure = (bool) $input->getOption('i-am-sure');
        if (! $iAmSure) {
            $output->writeln('<error>Please supply the i-am-sure option to confirm removal.</error>');
            return Command::INVALID;
        }

        if ('all' === $this->type) {
            $allTables = array_merge(
                // Config::inst()->get(self::class, 'search_history_tables'),
                Config::inst()->get(self::class, 'index_tables')
            );
        } elseif ('history' === $this->type) {
            // $allTables = Config::inst()->get(self::class, 'search_history_tables');
            $output->writeln('<error>Search history removal is not implemented.</error>');
            return Command::INVALID;
        } elseif ('indexes' === $this->type) {
            $allTables = Config::inst()->get(self::class, 'index_tables');
        } else {
            $output->writeln('<error>Please set type to all or indexes.</error>');
            return Command::INVALID;
        }

        foreach ($allTables as $table) {
            $this->flushNow(sprintf('Clear "%s"', $table), 'deleted');
            if (method_exists(DB::get_conn(), 'clearTable')) {
                // @DB::query("DROP \"$table\"");
                DB::get_conn()->clearTable($table);
            } else {
                DB::query(sprintf('TRUNCATE "%s"', $table));
            }
        }

        $this->runEnd();
        return Command::SUCCESS;
    }
}
