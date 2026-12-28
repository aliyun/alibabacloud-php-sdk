<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesResponseBody;

use AlibabaCloud\Dara\Model;

class syncResult extends Model
{
    /**
     * @var string
     */
    public $engineUser;

    /**
     * @var string
     */
    public $error;

    /**
     * @var bool
     */
    public $synced;
    protected $_name = [
        'engineUser' => 'EngineUser',
        'error' => 'Error',
        'synced' => 'Synced',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->engineUser) {
            $res['EngineUser'] = $this->engineUser;
        }

        if (null !== $this->error) {
            $res['Error'] = $this->error;
        }

        if (null !== $this->synced) {
            $res['Synced'] = $this->synced;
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
        if (isset($map['EngineUser'])) {
            $model->engineUser = $map['EngineUser'];
        }

        if (isset($map['Error'])) {
            $model->error = $map['Error'];
        }

        if (isset($map['Synced'])) {
            $model->synced = $map['Synced'];
        }

        return $model;
    }
}
