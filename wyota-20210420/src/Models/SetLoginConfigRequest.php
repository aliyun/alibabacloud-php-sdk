<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class SetLoginConfigRequest extends Model
{
    /**
     * @var bool
     */
    public $hideOrgIdPage;

    /**
     * @var string
     */
    public $mainBizType;

    /**
     * @var string
     */
    public $officeSiteId;

    /**
     * @var string
     */
    public $terminalGroupId;
    protected $_name = [
        'hideOrgIdPage' => 'HideOrgIdPage',
        'mainBizType' => 'MainBizType',
        'officeSiteId' => 'OfficeSiteId',
        'terminalGroupId' => 'TerminalGroupId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hideOrgIdPage) {
            $res['HideOrgIdPage'] = $this->hideOrgIdPage;
        }

        if (null !== $this->mainBizType) {
            $res['MainBizType'] = $this->mainBizType;
        }

        if (null !== $this->officeSiteId) {
            $res['OfficeSiteId'] = $this->officeSiteId;
        }

        if (null !== $this->terminalGroupId) {
            $res['TerminalGroupId'] = $this->terminalGroupId;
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
        if (isset($map['HideOrgIdPage'])) {
            $model->hideOrgIdPage = $map['HideOrgIdPage'];
        }

        if (isset($map['MainBizType'])) {
            $model->mainBizType = $map['MainBizType'];
        }

        if (isset($map['OfficeSiteId'])) {
            $model->officeSiteId = $map['OfficeSiteId'];
        }

        if (isset($map['TerminalGroupId'])) {
            $model->terminalGroupId = $map['TerminalGroupId'];
        }

        return $model;
    }
}
