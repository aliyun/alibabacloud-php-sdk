<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models\GetResolveGitConflictResultResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetResolveGitConflictResultResponseBody\data\applyChangeDataErrors;

class data extends Model
{
    /**
     * @var applyChangeDataErrors[]
     */
    public $applyChangeDataErrors;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $resolveConflictSuccess;

    /**
     * @var string
     */
    public $ticketStatus;
    protected $_name = [
        'applyChangeDataErrors' => 'applyChangeDataErrors',
        'message' => 'message',
        'resolveConflictSuccess' => 'resolveConflictSuccess',
        'ticketStatus' => 'ticketStatus',
    ];

    public function validate()
    {
        if (\is_array($this->applyChangeDataErrors)) {
            Model::validateArray($this->applyChangeDataErrors);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applyChangeDataErrors) {
            if (\is_array($this->applyChangeDataErrors)) {
                $res['applyChangeDataErrors'] = [];
                $n1 = 0;
                foreach ($this->applyChangeDataErrors as $item1) {
                    $res['applyChangeDataErrors'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->resolveConflictSuccess) {
            $res['resolveConflictSuccess'] = $this->resolveConflictSuccess;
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
        if (isset($map['applyChangeDataErrors'])) {
            if (!empty($map['applyChangeDataErrors'])) {
                $model->applyChangeDataErrors = [];
                $n1 = 0;
                foreach ($map['applyChangeDataErrors'] as $item1) {
                    $model->applyChangeDataErrors[$n1] = applyChangeDataErrors::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['resolveConflictSuccess'])) {
            $model->resolveConflictSuccess = $map['resolveConflictSuccess'];
        }

        if (isset($map['ticketStatus'])) {
            $model->ticketStatus = $map['ticketStatus'];
        }

        return $model;
    }
}
