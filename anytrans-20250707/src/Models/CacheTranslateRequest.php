<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AnyTrans\V20250707\Models;

use AlibabaCloud\Dara\Model;

class CacheTranslateRequest extends Model
{
    /**
     * @var string
     */
    public $model;

    /**
     * @var string
     */
    public $operation;

    /**
     * @var string
     */
    public $srcText;

    /**
     * @var string
     */
    public $tgtLang;

    /**
     * @var string
     */
    public $tgtText;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'model' => 'model',
        'operation' => 'operation',
        'srcText' => 'srcText',
        'tgtLang' => 'tgtLang',
        'tgtText' => 'tgtText',
        'workspaceId' => 'workspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->model) {
            $res['model'] = $this->model;
        }

        if (null !== $this->operation) {
            $res['operation'] = $this->operation;
        }

        if (null !== $this->srcText) {
            $res['srcText'] = $this->srcText;
        }

        if (null !== $this->tgtLang) {
            $res['tgtLang'] = $this->tgtLang;
        }

        if (null !== $this->tgtText) {
            $res['tgtText'] = $this->tgtText;
        }

        if (null !== $this->workspaceId) {
            $res['workspaceId'] = $this->workspaceId;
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
        if (isset($map['model'])) {
            $model->model = $map['model'];
        }

        if (isset($map['operation'])) {
            $model->operation = $map['operation'];
        }

        if (isset($map['srcText'])) {
            $model->srcText = $map['srcText'];
        }

        if (isset($map['tgtLang'])) {
            $model->tgtLang = $map['tgtLang'];
        }

        if (isset($map['tgtText'])) {
            $model->tgtText = $map['tgtText'];
        }

        if (isset($map['workspaceId'])) {
            $model->workspaceId = $map['workspaceId'];
        }

        return $model;
    }
}
