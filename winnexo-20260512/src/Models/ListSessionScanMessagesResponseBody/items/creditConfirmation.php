<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\items;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\items\creditConfirmation\candidates;

class creditConfirmation extends Model
{
    /**
     * @var candidates[]
     */
    public $candidates;

    /**
     * @var string
     */
    public $sourceTurnId;
    protected $_name = [
        'candidates' => 'candidates',
        'sourceTurnId' => 'sourceTurnId',
    ];

    public function validate()
    {
        if (\is_array($this->candidates)) {
            Model::validateArray($this->candidates);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->candidates) {
            if (\is_array($this->candidates)) {
                $res['candidates'] = [];
                $n1 = 0;
                foreach ($this->candidates as $item1) {
                    $res['candidates'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceTurnId) {
            $res['sourceTurnId'] = $this->sourceTurnId;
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
        if (isset($map['candidates'])) {
            if (!empty($map['candidates'])) {
                $model->candidates = [];
                $n1 = 0;
                foreach ($map['candidates'] as $item1) {
                    $model->candidates[$n1] = candidates::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['sourceTurnId'])) {
            $model->sourceTurnId = $map['sourceTurnId'];
        }

        return $model;
    }
}
