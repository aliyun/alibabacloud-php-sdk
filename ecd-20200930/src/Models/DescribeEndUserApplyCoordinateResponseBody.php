<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEndUserApplyCoordinateResponseBody\desktopApplyCoordinateModels;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEndUserApplyCoordinateResponseBody\desktopGroupApplyCoordinateModels;

class DescribeEndUserApplyCoordinateResponseBody extends Model
{
    /**
     * @var desktopApplyCoordinateModels[]
     */
    public $desktopApplyCoordinateModels;

    /**
     * @var desktopGroupApplyCoordinateModels[]
     */
    public $desktopGroupApplyCoordinateModels;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'desktopApplyCoordinateModels' => 'DesktopApplyCoordinateModels',
        'desktopGroupApplyCoordinateModels' => 'DesktopGroupApplyCoordinateModels',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->desktopApplyCoordinateModels)) {
            Model::validateArray($this->desktopApplyCoordinateModels);
        }
        if (\is_array($this->desktopGroupApplyCoordinateModels)) {
            Model::validateArray($this->desktopGroupApplyCoordinateModels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->desktopApplyCoordinateModels) {
            if (\is_array($this->desktopApplyCoordinateModels)) {
                $res['DesktopApplyCoordinateModels'] = [];
                $n1 = 0;
                foreach ($this->desktopApplyCoordinateModels as $item1) {
                    $res['DesktopApplyCoordinateModels'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->desktopGroupApplyCoordinateModels) {
            if (\is_array($this->desktopGroupApplyCoordinateModels)) {
                $res['DesktopGroupApplyCoordinateModels'] = [];
                $n1 = 0;
                foreach ($this->desktopGroupApplyCoordinateModels as $item1) {
                    $res['DesktopGroupApplyCoordinateModels'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['DesktopApplyCoordinateModels'])) {
            if (!empty($map['DesktopApplyCoordinateModels'])) {
                $model->desktopApplyCoordinateModels = [];
                $n1 = 0;
                foreach ($map['DesktopApplyCoordinateModels'] as $item1) {
                    $model->desktopApplyCoordinateModels[$n1] = desktopApplyCoordinateModels::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DesktopGroupApplyCoordinateModels'])) {
            if (!empty($map['DesktopGroupApplyCoordinateModels'])) {
                $model->desktopGroupApplyCoordinateModels = [];
                $n1 = 0;
                foreach ($map['DesktopGroupApplyCoordinateModels'] as $item1) {
                    $model->desktopGroupApplyCoordinateModels[$n1] = desktopGroupApplyCoordinateModels::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
