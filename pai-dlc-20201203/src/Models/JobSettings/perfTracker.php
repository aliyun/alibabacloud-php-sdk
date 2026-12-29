<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models\JobSettings;

use AlibabaCloud\Dara\Model;

class perfTracker extends Model
{
    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var int
     */
    public $endStep;

    /**
     * @var string
     */
    public $params;

    /**
     * @var int
     */
    public $startStep;
    protected $_name = [
        'enabled' => 'Enabled',
        'endStep' => 'EndStep',
        'params' => 'Params',
        'startStep' => 'StartStep',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->endStep) {
            $res['EndStep'] = $this->endStep;
        }

        if (null !== $this->params) {
            $res['Params'] = $this->params;
        }

        if (null !== $this->startStep) {
            $res['StartStep'] = $this->startStep;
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
        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['EndStep'])) {
            $model->endStep = $map['EndStep'];
        }

        if (isset($map['Params'])) {
            $model->params = $map['Params'];
        }

        if (isset($map['StartStep'])) {
            $model->startStep = $map['StartStep'];
        }

        return $model;
    }
}
