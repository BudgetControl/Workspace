<?php

use Phinx\Seed\AbstractSeed;
use Budgetcontrol\Library\Model\User;
use Budgetcontrol\Library\Model\Workspace;
use Budgetcontrol\Library\Model\Currency;
use Budgetcontrol\Library\Model\WorkspaceSettings as Model;
use Budgetcontrol\Library\ValueObject\WorkspaceSetting;
use Illuminate\Database\Capsule\Manager as DB;

class WorkspaceSeed extends AbstractSeed
{

    public function run(): void
    {
        \Budgetcontrol\Seeds\Resources\Seeds\WorkspaceSeeds::create(
            Workspace::class,
            [
                'name' => 'test',
                'description' => 'test',
                'current' => 1,
                'user_id' => 1,
                'uuid' => '4373a9a3-a481-4d5a-b8fe-c0571be7efe3',
            ]
        );

        DB::table('workspaces_users_mm')->insert([
            'workspace_id' => 2,
            'user_id' => 1,
        ]);

        $workspaceSettings = new Model();
        $workspaceSettings->workspace_id = 2;
        $workspaceSettings->setting = 'app_configurations';
        $workspaceSettings->data = WorkspaceSetting::create(Currency::find(2), 1);
        $workspaceSettings->save();

    }
}
