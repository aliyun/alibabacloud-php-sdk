<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomAnalysisOutput extends Model
{
    /**
     * @var int
     */
    public $maxRows;

    /**
     * @var string
     */
    public $name;

    /**
     * @var CleanRoomOutputDestination
     */
    public $outputDestination;
    protected $_name = [
        'maxRows' => 'maxRows',
        'name' => 'name',
        'outputDestination' => 'outputDestination',
    ];

    public function validate()
    {
        if (null !== $this->outputDestination) {
            $this->outputDestination->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxRows) {
            $res['maxRows'] = $this->maxRows;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->outputDestination) {
            $res['outputDestination'] = null !== $this->outputDestination ? $this->outputDestination->toArray($noStream) : $this->outputDestination;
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
        if (isset($map['maxRows'])) {
            $model->maxRows = $map['maxRows'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['outputDestination'])) {
            $model->outputDestination = CleanRoomOutputDestination::fromMap($map['outputDestination']);
        }

        return $model;
    }
}
