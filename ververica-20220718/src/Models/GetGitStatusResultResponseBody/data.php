<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusResultResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DataDiffsValue;

class data extends Model
{
    /**
     * @var DataDiffsValue[][]
     */
    public $diffs;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $statusSuccess;

    /**
     * @var string
     */
    public $ticketStatus;
    protected $_name = [
        'diffs' => 'diffs',
        'message' => 'message',
        'statusSuccess' => 'statusSuccess',
        'ticketStatus' => 'ticketStatus',
    ];

    public function validate()
    {
        if (\is_array($this->diffs)) {
            Model::validateArray($this->diffs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->diffs) {
            if (\is_array($this->diffs)) {
                $res['diffs'] = [];
                foreach ($this->diffs as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['diffs'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['diffs'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->statusSuccess) {
            $res['statusSuccess'] = $this->statusSuccess;
        }

        if (null !== $this->ticketStatus) {
            $res['ticketStatus'] = $this->ticketStatus;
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
        if (isset($map['diffs'])) {
            if (!empty($map['diffs'])) {
                $model->diffs = [];
                foreach ($map['diffs'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->diffs[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->diffs[$key1][$n2] = DataDiffsValue::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['statusSuccess'])) {
            $model->statusSuccess = $map['statusSuccess'];
        }

        if (isset($map['ticketStatus'])) {
            $model->ticketStatus = $map['ticketStatus'];
        }

        return $model;
    }
}
