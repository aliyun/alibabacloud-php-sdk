<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEndUserApplyCoordinateResponseBody;

use AlibabaCloud\Dara\Model;

class desktopGroupApplyCoordinateModels extends Model
{
    /**
     * @var int
     */
    public $applyCoordinateTime;

    /**
     * @var string
     */
    public $desktopId;

    /**
     * @var string
     */
    public $endUserId;
    protected $_name = [
        'applyCoordinateTime' => 'ApplyCoordinateTime',
        'desktopId' => 'DesktopId',
        'endUserId' => 'EndUserId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applyCoordinateTime) {
            $res['ApplyCoordinateTime'] = $this->applyCoordinateTime;
        }

        if (null !== $this->desktopId) {
            $res['DesktopId'] = $this->desktopId;
        }

        if (null !== $this->endUserId) {
            $res['EndUserId'] = $this->endUserId;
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
        if (isset($map['ApplyCoordinateTime'])) {
            $model->applyCoordinateTime = $map['ApplyCoordinateTime'];
        }

        if (isset($map['DesktopId'])) {
            $model->desktopId = $map['DesktopId'];
        }

        if (isset($map['EndUserId'])) {
            $model->endUserId = $map['EndUserId'];
        }

        return $model;
    }
}
