<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class ResolveGitConflictAsyncRequest extends Model
{
    /**
     * @var Conflict[]
     */
    public $conflicts;

    /**
     * @var string
     */
    public $latestCommitId;
    protected $_name = [
        'conflicts' => 'conflicts',
        'latestCommitId' => 'latestCommitId',
    ];

    public function validate()
    {
        if (\is_array($this->conflicts)) {
            Model::validateArray($this->conflicts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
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

        return $model;
    }
}
