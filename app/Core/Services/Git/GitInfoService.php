<?php

namespace App\Core\Services\Git;

use MarkWalet\GitState\Drivers\GitDriver;

class GitInfoService
{
    protected ?GitDriver $git = null;

    protected ?string $branch = null;
    protected ?string $commit = null;

    public function __construct(GitDriver $gitDriver)
    {
        $this->git = $this->isAvailable() ? $gitDriver : null;

        if ($this->git) {
            $this->branch = $gitDriver->currentBranch();
            $this->commit = $gitDriver->latestCommitHash();
        }
    }

    protected function isAvailable(): bool
    {
        return is_dir(base_path('.git'));
    }

    public function commit(): ?string
    {
        return $this->commit;
    }

    public function branch(): ?string
    {
        return $this->branch;
    }

    public function getInfo(): array
    {
        return [
            'branch' => $this->branch(),
            'commit' => $this->commit()
        ];
    }
}
