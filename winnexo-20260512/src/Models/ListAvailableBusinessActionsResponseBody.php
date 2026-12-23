<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody\diagnostics;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody\items;

class ListAvailableBusinessActionsResponseBody extends Model
{
    /**
     * @var bool
     */
    public $blocked;

    /**
     * @var string
     */
    public $code;

    /**
     * @var diagnostics[]
     */
    public $diagnostics;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $message;

    /**
     * @var int
     */
    public $page;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'blocked' => 'blocked',
        'code' => 'code',
        'diagnostics' => 'diagnostics',
        'items' => 'items',
        'message' => 'message',
        'page' => 'page',
        'pageSize' => 'pageSize',
        'requestId' => 'requestId',
        'total' => 'total',
    ];

    public function validate()
    {
        if (\is_array($this->diagnostics)) {
            Model::validateArray($this->diagnostics);
        }
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blocked) {
            $res['blocked'] = $this->blocked;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->diagnostics) {
            if (\is_array($this->diagnostics)) {
                $res['diagnostics'] = [];
                $n1 = 0;
                foreach ($this->diagnostics as $item1) {
                    $res['diagnostics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->page) {
            $res['page'] = $this->page;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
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
        if (isset($map['blocked'])) {
            $model->blocked = $map['blocked'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['diagnostics'])) {
            if (!empty($map['diagnostics'])) {
                $model->diagnostics = [];
                $n1 = 0;
                foreach ($map['diagnostics'] as $item1) {
                    $model->diagnostics[$n1] = diagnostics::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['items'])) {
            if (!empty($map['items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['page'])) {
            $model->page = $map['page'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        return $model;
    }
}
