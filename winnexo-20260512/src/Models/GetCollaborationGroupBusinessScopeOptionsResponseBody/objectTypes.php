<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody;

use AlibabaCloud\Dara\Model;

class objectTypes extends Model
{
    /**
     * @var string
     */
    public $allDisabledReason;

    /**
     * @var bool
     */
    public $canSelectAll;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'allDisabledReason' => 'allDisabledReason',
        'canSelectAll' => 'canSelectAll',
        'displayName' => 'displayName',
        'name' => 'name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allDisabledReason) {
            $res['allDisabledReason'] = $this->allDisabledReason;
        }

        if (null !== $this->canSelectAll) {
            $res['canSelectAll'] = $this->canSelectAll;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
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
        if (isset($map['allDisabledReason'])) {
            $model->allDisabledReason = $map['allDisabledReason'];
        }

        if (isset($map['canSelectAll'])) {
            $model->canSelectAll = $map['canSelectAll'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        return $model;
    }
}
