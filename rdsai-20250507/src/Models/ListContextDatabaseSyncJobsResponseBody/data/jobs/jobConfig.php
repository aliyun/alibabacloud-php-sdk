<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ListContextDatabaseSyncJobsResponseBody\data\jobs;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\RdsAi\V20250507\Models\ListContextDatabaseSyncJobsResponseBody\data\jobs\jobConfig\nodeSync;

class jobConfig extends Model
{
    /**
     * @var nodeSync
     */
    public $nodeSync;
    protected $_name = [
        'nodeSync' => 'NodeSync',
    ];

    public function validate()
    {
        if (null !== $this->nodeSync) {
            $this->nodeSync->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nodeSync) {
            $res['NodeSync'] = null !== $this->nodeSync ? $this->nodeSync->toArray($noStream) : $this->nodeSync;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['NodeSync'])) {
            $model->nodeSync = nodeSync::fromMap($map['NodeSync']);
        }

        return $model;
    }
}
