<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexOptionsResponseBody\data\parents\dimensions;

use AlibabaCloud\Dara\Model;

class paths extends Model
{
    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $roleDisplayName;
    protected $_name = [
        'path' => 'Path',
        'role' => 'Role',
        'roleDisplayName' => 'RoleDisplayName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->path) {
            $res['Path'] = $this->path;
        }

        if (null !== $this->role) {
            $res['Role'] = $this->role;
        }

        if (null !== $this->roleDisplayName) {
            $res['RoleDisplayName'] = $this->roleDisplayName;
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
        if (isset($map['Path'])) {
            $model->path = $map['Path'];
        }

        if (isset($map['Role'])) {
            $model->role = $map['Role'];
        }

        if (isset($map['RoleDisplayName'])) {
            $model->roleDisplayName = $map['RoleDisplayName'];
        }

        return $model;
    }
}
