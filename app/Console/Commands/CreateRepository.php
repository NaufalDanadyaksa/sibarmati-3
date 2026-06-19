<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputOption;
use Illuminate\Support\Str;

class CreateRepository extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'make:repository';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new repository class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Repository';

    /**
     * Execute the console command.
     *
     * @return bool|null
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function handle()
    {
        if ($this->option('interface')) {
            $this->generateInterface();
        }

        return parent::handle();
    }

    /**
     * Generate the repository interface contract.
     *
     * @return void
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function generateInterface()
    {
        $className = $this->getNameInput();
        if (str_ends_with($className, 'Repository')) {
            $interfaceName = $className . 'Interface';
        } else {
            $interfaceName = $className . 'RepositoryInterface';
        }
        
        $qualifiedInterfaceName = $this->qualifyInterfaceClass($interfaceName);
        $path = $this->getPath($qualifiedInterfaceName);

        if ((! $this->hasOption('force') || ! $this->option('force')) && $this->alreadyExists($interfaceName)) {
            $this->components->error("Interface {$interfaceName} already exists.");
            return;
        }

        $this->makeDirectory($path);
        
        $stub = $this->files->get($this->getInterfaceStub());
        
        // For the interface, replace namespace and class
        $stub = $this->replaceNamespace($stub, $qualifiedInterfaceName)->replaceClass($stub, $qualifiedInterfaceName);

        $this->files->put($path, $this->sortImports($stub));
        
        $this->components->info("Interface created successfully at [{$path}].");
    }

    /**
     * Get the interface stub file for the generator.
     *
     * @return string
     */
    protected function getInterfaceStub()
    {
        return base_path('stubs/repository.interface.stub');
    }

    /**
     * Qualify the interface class name.
     *
     * @param string $name
     * @return string
     */
    protected function qualifyInterfaceClass($name)
    {
        $name = ltrim($name, '\\/');
        $name = str_replace('/', '\\', $name);
        $rootNamespace = $this->rootNamespace();

        if (str_starts_with($name, $rootNamespace)) {
            return $name;
        }

        return $rootNamespace . 'Repositories\\Contracts\\' . $name;
    }

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return base_path('stubs/repository.stub');
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\Repositories';
    }

    /**
     * Build the class with the given name.
     *
     * @param  string  $name
     * @return string
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        $stub = $this->replaceInterface($stub);
        $stub = $this->replaceModel($stub);

        // Normalize line endings
        $stub = str_replace(["\r\n", "\r"], "\n", $stub);

        // Collapse multiple empty lines down to a single empty line
        $stub = preg_replace("/\n{3,}/", "\n\n", $stub);

        // Clean double spaces before opening braces or implements
        $stub = preg_replace('/[ \t]+{/', ' {', $stub);
        $stub = preg_replace('/[ \t]+implements/', ' implements', $stub);

        return $stub;
    }

    /**
     * Replace the interface implementation for the repository.
     *
     * @param string $stub
     * @return string
     */
    protected function replaceInterface($stub)
    {
        if ($this->option('interface')) {
            $className = $this->getNameInput();
            if (str_ends_with($className, 'Repository')) {
                $interfaceName = $className . 'Interface';
            } else {
                $interfaceName = $className . 'RepositoryInterface';
            }
            $qualifiedInterface = $this->qualifyInterfaceClass($interfaceName);
            $interfaceBaseName = class_basename($qualifiedInterface);

            $stub = str_replace('{{ interfaceImport }}', "use {$qualifiedInterface};", $stub);
            $stub = str_replace('{{ implements }}', "implements {$interfaceBaseName}", $stub);
        } else {
            $stub = str_replace('{{ interfaceImport }}', '', $stub);
            $stub = str_replace('{{ implements }}', '', $stub);
        }

        return $stub;
    }

    /**
     * Replace the model class for the repository.
     *
     * @param string $stub
     * @return string
     */
    protected function replaceModel($stub)
    {
        if ($this->option('model')) {
            $model = $this->option('model');
            $qualifiedModel = $this->qualifyModel($model);
            $modelClass = class_basename($qualifiedModel);

            $stub = str_replace('{{ modelImport }}', "use {$qualifiedModel};", $stub);
            $stub = str_replace('{{ constructorParams }}', "protected {$modelClass} \$model", $stub);
        } else {
            $stub = str_replace('{{ modelImport }}', '', $stub);
            $stub = str_replace('{{ constructorParams }}', '', $stub);
        }

        return $stub;
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['force', 'f', InputOption::VALUE_NONE, 'Create the class even if the class already exists'],
            ['model', 'm', InputOption::VALUE_OPTIONAL, 'The model class that the repository is for'],
            ['interface', 'i', InputOption::VALUE_NONE, 'Create a repository interface along with the repository implementation'],
        ];
    }
}
