<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models\RunPipelineRequest;

use AlibabaCloud\Dara\Model;

class backfill extends Model
{
    /**
     * @var string
     */
    public $backfillId;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $expectedVersion;

    /**
     * @var string[]
     */
    public $keyColumns;

    /**
     * @var string
     */
    public $onConflict;
    protected $_name = [
        'backfillId' => 'backfillId',
        'clientToken' => 'clientToken',
        'expectedVersion' => 'expectedVersion',
        'keyColumns' => 'keyColumns',
        'onConflict' => 'onConflict',
    ];

    public function validate()
    {
        if (\is_array($this->keyColumns)) {
            Model::validateArray($this->keyColumns);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->backfillId) {
            $res['backfillId'] = $this->backfillId;
        }

        if (null !== $this->clientToken) {
            $res['clientToken'] = $this->clientToken;
        }

        if (null !== $this->expectedVersion) {
            $res['expectedVersion'] = $this->expectedVersion;
        }

        if (null !== $this->keyColumns) {
            if (\is_array($this->keyColumns)) {
                $res['keyColumns'] = [];
                $n1 = 0;
                foreach ($this->keyColumns as $item1) {
                    $res['keyColumns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->onConflict) {
            $res['onConflict'] = $this->onConflict;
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
        if (isset($map['backfillId'])) {
            $model->backfillId = $map['backfillId'];
        }

        if (isset($map['clientToken'])) {
            $model->clientToken = $map['clientToken'];
        }

        if (isset($map['expectedVersion'])) {
            $model->expectedVersion = $map['expectedVersion'];
        }

        if (isset($map['keyColumns'])) {
            if (!empty($map['keyColumns'])) {
                $model->keyColumns = [];
                $n1 = 0;
                foreach ($map['keyColumns'] as $item1) {
                    $model->keyColumns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['onConflict'])) {
            $model->onConflict = $map['onConflict'];
        }

        return $model;
    }
}
