<?php

use Deptrac\Deptrac\Contract\Config\Collector\DirectoryConfig;
use Deptrac\Deptrac\Contract\Config\DeptracConfig;
use Deptrac\Deptrac\Contract\Config\Layer;
use Deptrac\Deptrac\Contract\Config\Ruleset;

return static function (DeptracConfig $config): void {
    $layer = fn (string $name, string $path) => Layer::withName($name)
        ->collectors(DirectoryConfig::create('app/'.$path.'/.*'));

    $config->paths('app')->layers(
        $domain = $layer('Domain', 'Domain'),
        $contracts = $layer('Repository interfaces', 'Application/Contracts'),
        $application = $layer('Application', 'Application/(Services|Events)'),
        $presentation = $layer('Presentation', 'Presentation'),
        $infrastructure = $layer('Infrastructure', 'Infrastructure'),
        $providers = $layer('Configuration', 'Providers'),
    )->rulesets(
        Ruleset::forLayer($domain),
        Ruleset::forLayer($contracts)->accesses($domain),
        Ruleset::forLayer($application)->accesses($contracts, $domain),
        Ruleset::forLayer($presentation)->accesses($application, $domain),
        Ruleset::forLayer($infrastructure)->accesses($contracts, $domain),
        Ruleset::forLayer($providers)->accesses($domain, $contracts, $infrastructure, $application, $presentation),
    );
};
