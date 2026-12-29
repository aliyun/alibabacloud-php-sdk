<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ListContextDatabaseSyncJobsResponseBody\data\jobs\jobConfig;

use AlibabaCloud\Dara\Model;

class nodeSync extends Model
{
    /**
     * @var string
     */
    public $sourceDeletion;

    /**
     * @var string
     */
    public $structureConflict;

    /**
     * @var string
     */
    public $structureMode;
    protected $_name = [
        'sourceDeletion' => 'SourceDeletion',
        'structureConflict' => 'StructureConflict',
        'structureMode' => 'StructureMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->sourceDeletion) {
            $res['SourceDeletion'] = $this->sourceDeletion;
        }

        if (null !== $this->structureConflict) {
            $res['StructureConflict'] = $this->structureConflict;
        }

        if (null !== $this->structureMode) {
            $res['StructureMode'] = $this->structureMode;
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
        if (isset($map['SourceDeletion'])) {
            $model->sourceDeletion = $map['SourceDeletion'];
        }

        if (isset($map['StructureConflict'])) {
            $model->structureConflict = $map['StructureConflict'];
        }

        if (isset($map['StructureMode'])) {
            $model->structureMode = $map['StructureMode'];
        }

        return $model;
    }
}
