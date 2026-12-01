<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class CreatePostTransferLogToSlsRequest extends Model
{
    /**
     * @var string
     */
    public $existedProjectName;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $slsRegionId;

    /**
     * @var int
     */
    public $ttl;
    protected $_name = [
        'existedProjectName' => 'ExistedProjectName',
        'projectName' => 'ProjectName',
        'slsRegionId' => 'SlsRegionId',
        'ttl' => 'Ttl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->existedProjectName) {
            $res['ExistedProjectName'] = $this->existedProjectName;
        }

        if (null !== $this->projectName) {
            $res['ProjectName'] = $this->projectName;
        }

        if (null !== $this->slsRegionId) {
            $res['SlsRegionId'] = $this->slsRegionId;
        }

        if (null !== $this->ttl) {
            $res['Ttl'] = $this->ttl;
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
        if (isset($map['ExistedProjectName'])) {
            $model->existedProjectName = $map['ExistedProjectName'];
        }

        if (isset($map['ProjectName'])) {
            $model->projectName = $map['ProjectName'];
        }

        if (isset($map['SlsRegionId'])) {
            $model->slsRegionId = $map['SlsRegionId'];
        }

        if (isset($map['Ttl'])) {
            $model->ttl = $map['Ttl'];
        }

        return $model;
    }
}
