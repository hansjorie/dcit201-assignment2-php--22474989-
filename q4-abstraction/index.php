<?php
//Daniel Hans-Jorie
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . " records\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $orderedRow = [];
            foreach ($columns as $column) {
                $orderedRow[] = $row[$column] ?? '';
            }
            $lines[] = $this->formatRow($orderedRow);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->formatCsvLine($row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function formatCsvLine(array $values): string
    {
        $escaped = array_map(
            static fn ($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );
        return implode(',', $escaped);
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title;
        if ($columns === []) {
            return $header;
        }

        $header .= "\n\n| " . implode(' | ', $columns) . " |\n";
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $header;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn ($value): string => str_replace('|', '\|', (string) $value),
            $row
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    if ($basename === '' || basename($basename) !== $basename) {
        throw new InvalidArgumentException('Basename must be a non-empty filename without directory components.');
    }

    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create the output directory.');
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $path = $outputDirectory . DIRECTORY_SEPARATOR . $filename;
    if (file_put_contents($path, $exporter->export($rows)) === false) {
        throw new RuntimeException('Could not write report to ' . $path);
    }

    return 'output/' . $filename;
}

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 82, 'DCIT 202' => 74],
    ['Student' => 'Kojo Owusu', 'DCIT 201' => 76, 'DCIT 202' => 88],
    ['Student' => 'Esi Boateng', 'DCIT 201' => 91, 'DCIT 202' => 69],
];

$csvExporter = new CsvExporter('Lab Scores', '2026-12-24');
$markdownExporter = new MarkdownExporter('Lab Scores', '2026-12-24');

echo "CSV report:\n" . $csvExporter->export($rows) . PHP_EOL . PHP_EOL;
echo "Markdown report:\n" . $markdownExporter->export($rows) . PHP_EOL . PHP_EOL;
echo 'Saved: ' . saveReport($csvExporter, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdownExporter, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Abstract report', '2026-12-24');
} catch (Error $error) {
    echo 'Abstract exporter cannot be instantiated: ' . $error->getMessage() . PHP_EOL;
}
