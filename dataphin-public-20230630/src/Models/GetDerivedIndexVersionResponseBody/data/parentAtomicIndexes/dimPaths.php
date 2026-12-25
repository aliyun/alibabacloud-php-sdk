<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\parentAtomicIndexes;

use AlibabaCloud\Dara\Model;

class dimPaths extends Model
{
    /**
     * @var string
     */
    public $dimCn;

    /**
     * @var int
     */
    public $dimId;

    /**
     * @var string
     */
    public $dimName;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $roleForIndex;
    protected $_name = [
        'dimCn' => 'DimCn',
        'dimId' => 'DimId',
        'dimName' => 'DimName',
        'path' => 'Path',
        'roleForIndex' => 'RoleForIndex',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimCn) {
            $res['DimCn'] = $this->dimCn;
        }

        if (null !== $this->dimId) {
            $res['DimId'] = $this->dimId;
        }

        if (null !== $this->dimName) {
            $res['DimName'] = $this->dimName;
        }

        if (null !== $this->path) {
            $res['Path'] = $this->path;
        }

        if (null !== $this->roleForIndex) {
            $res['RoleForIndex'] = $this->roleForIndex;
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
        if (isset($map['DimCn'])) {
            $model->dimCn = $map['DimCn'];
        }

        if (isset($map['DimId'])) {
            $model->dimId = $map['DimId'];
        }

        if (isset($map['DimName'])) {
            $model->dimName = $map['DimName'];
        }

        if (isset($map['Path'])) {
            $model->path = $map['Path'];
        }

        if (isset($map['RoleForIndex'])) {
            $model->roleForIndex = $map['RoleForIndex'];
        }

        return $model;
    }
}
