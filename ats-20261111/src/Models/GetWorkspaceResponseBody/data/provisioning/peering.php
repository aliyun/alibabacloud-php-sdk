<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering\issue;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering\items;

class peering extends Model
{
    /**
     * @var string
     */
    public $blockedBy;

    /**
     * @var string
     */
    public $detail;

    /**
     * @var issue
     */
    public $issue;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $kind;

    /**
     * @var string
     */
    public $state;

    /**
     * @var bool
     */
    public $verifying;
    protected $_name = [
        'blockedBy' => 'BlockedBy',
        'detail' => 'Detail',
        'issue' => 'Issue',
        'items' => 'Items',
        'kind' => 'Kind',
        'state' => 'State',
        'verifying' => 'Verifying',
    ];

    public function validate()
    {
        if (null !== $this->issue) {
            $this->issue->validate();
        }
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blockedBy) {
            $res['BlockedBy'] = $this->blockedBy;
        }

        if (null !== $this->detail) {
            $res['Detail'] = $this->detail;
        }

        if (null !== $this->issue) {
            $res['Issue'] = null !== $this->issue ? $this->issue->toArray($noStream) : $this->issue;
        }

        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['Items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['Items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->kind) {
            $res['Kind'] = $this->kind;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->verifying) {
            $res['Verifying'] = $this->verifying;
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
        if (isset($map['BlockedBy'])) {
            $model->blockedBy = $map['BlockedBy'];
        }

        if (isset($map['Detail'])) {
            $model->detail = $map['Detail'];
        }

        if (isset($map['Issue'])) {
            $model->issue = issue::fromMap($map['Issue']);
        }

        if (isset($map['Items'])) {
            if (!empty($map['Items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['Items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Kind'])) {
            $model->kind = $map['Kind'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['Verifying'])) {
            $model->verifying = $map['Verifying'];
        }

        return $model;
    }
}
