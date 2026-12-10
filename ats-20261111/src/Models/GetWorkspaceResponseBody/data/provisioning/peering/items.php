<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering\items\issue;

class items extends Model
{
    /**
     * @var issue
     */
    public $issue;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'issue' => 'Issue',
        'name' => 'Name',
        'state' => 'State',
    ];

    public function validate()
    {
        if (null !== $this->issue) {
            $this->issue->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->issue) {
            $res['Issue'] = null !== $this->issue ? $this->issue->toArray($noStream) : $this->issue;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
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
        if (isset($map['Issue'])) {
            $model->issue = issue::fromMap($map['Issue']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        return $model;
    }
}
