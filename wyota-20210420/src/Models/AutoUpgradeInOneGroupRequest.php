<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class AutoUpgradeInOneGroupRequest extends Model
{
    /**
     * @var string
     */
    public $mainBizType;

    /**
     * @var string
     */
    public $terminalGroupId;

    /**
     * @var bool
     */
    public $wakeUpByAgw;
    protected $_name = [
        'mainBizType' => 'MainBizType',
        'terminalGroupId' => 'TerminalGroupId',
        'wakeUpByAgw' => 'WakeUpByAgw',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mainBizType) {
            $res['MainBizType'] = $this->mainBizType;
        }

        if (null !== $this->terminalGroupId) {
            $res['TerminalGroupId'] = $this->terminalGroupId;
        }

        if (null !== $this->wakeUpByAgw) {
            $res['WakeUpByAgw'] = $this->wakeUpByAgw;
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
        if (isset($map['MainBizType'])) {
            $model->mainBizType = $map['MainBizType'];
        }

        if (isset($map['TerminalGroupId'])) {
            $model->terminalGroupId = $map['TerminalGroupId'];
        }

        if (isset($map['WakeUpByAgw'])) {
            $model->wakeUpByAgw = $map['WakeUpByAgw'];
        }

        return $model;
    }
}
