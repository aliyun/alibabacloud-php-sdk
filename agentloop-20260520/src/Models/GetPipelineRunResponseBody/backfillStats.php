<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineRunResponseBody;

use AlibabaCloud\Dara\Model;

class backfillStats extends Model
{
    /**
     * @var int
     */
    public $conflicts;

    /**
     * @var int
     */
    public $inserted;

    /**
     * @var int
     */
    public $skipped;

    /**
     * @var int
     */
    public $unconfirmed;

    /**
     * @var int
     */
    public $updated;
    protected $_name = [
        'conflicts' => 'conflicts',
        'inserted' => 'inserted',
        'skipped' => 'skipped',
        'unconfirmed' => 'unconfirmed',
        'updated' => 'updated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflicts) {
            $res['conflicts'] = $this->conflicts;
        }

        if (null !== $this->inserted) {
            $res['inserted'] = $this->inserted;
        }

        if (null !== $this->skipped) {
            $res['skipped'] = $this->skipped;
        }

        if (null !== $this->unconfirmed) {
            $res['unconfirmed'] = $this->unconfirmed;
        }

        if (null !== $this->updated) {
            $res['updated'] = $this->updated;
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
            $model->conflicts = $map['conflicts'];
        }

        if (isset($map['inserted'])) {
            $model->inserted = $map['inserted'];
        }

        if (isset($map['skipped'])) {
            $model->skipped = $map['skipped'];
        }

        if (isset($map['unconfirmed'])) {
            $model->unconfirmed = $map['unconfirmed'];
        }

        if (isset($map['updated'])) {
            $model->updated = $map['updated'];
        }

        return $model;
    }
}
