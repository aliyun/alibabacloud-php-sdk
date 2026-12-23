<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\scope\group;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\scope\personal;

class scope extends Model
{
    /**
     * @var group
     */
    public $group;

    /**
     * @var personal
     */
    public $personal;
    protected $_name = [
        'group' => 'group',
        'personal' => 'personal',
    ];

    public function validate()
    {
        if (null !== $this->group) {
            $this->group->validate();
        }
        if (null !== $this->personal) {
            $this->personal->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->group) {
            $res['group'] = null !== $this->group ? $this->group->toArray($noStream) : $this->group;
        }

        if (null !== $this->personal) {
            $res['personal'] = null !== $this->personal ? $this->personal->toArray($noStream) : $this->personal;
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
        if (isset($map['group'])) {
            $model->group = group::fromMap($map['group']);
        }

        if (isset($map['personal'])) {
            $model->personal = personal::fromMap($map['personal']);
        }

        return $model;
    }
}
