<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models\GetPullGitResultResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ververica\V20220718\Models\Conflict;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPullGitResultResponseBody\data\applyChangeDataErrors;

class data extends Model
{
    /**
     * @var applyChangeDataErrors[]
     */
    public $applyChangeDataErrors;

    /**
     * @var Conflict[]
     */
    public $conflicts;

    /**
     * @var string
     */
    public $latestCommitId;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $pullSuccess;

    /**
     * @var string
     */
    public $ticketStatus;
    protected $_name = [
        'applyChangeDataErrors' => 'applyChangeDataErrors',
        'conflicts' => 'conflicts',
        'latestCommitId' => 'latestCommitId',
        'message' => 'message',
        'pullSuccess' => 'pullSuccess',
        'ticketStatus' => 'ticketStatus',
    ];

    public function validate()
    {
        if (\is_array($this->applyChangeDataErrors)) {
            Model::validateArray($this->applyChangeDataErrors);
        }
        if (\is_array($this->conflicts)) {
            Model::validateArray($this->conflicts);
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

        if (null !== $this->conflicts) {
            if (\is_array($this->conflicts)) {
                $res['conflicts'] = [];
                $n1 = 0;
                foreach ($this->conflicts as $item1) {
                    $res['conflicts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->latestCommitId) {
            $res['latestCommitId'] = $this->latestCommitId;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->pullSuccess) {
            $res['pullSuccess'] = $this->pullSuccess;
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

        if (isset($map['conflicts'])) {
            if (!empty($map['conflicts'])) {
                $model->conflicts = [];
                $n1 = 0;
                foreach ($map['conflicts'] as $item1) {
                    $model->conflicts[$n1] = Conflict::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['latestCommitId'])) {
            $model->latestCommitId = $map['latestCommitId'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['pullSuccess'])) {
            $model->pullSuccess = $map['pullSuccess'];
        }

        if (isset($map['ticketStatus'])) {
            $model->ticketStatus = $map['ticketStatus'];
        }

        return $model;
    }
}
