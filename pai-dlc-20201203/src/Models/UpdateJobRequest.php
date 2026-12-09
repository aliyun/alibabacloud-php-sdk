<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class UpdateJobRequest extends Model
{
    /**
     * @var string
     */
    public $accessibility;

    /**
     * @var string
     */
    public $description;

    /**
     * @var HotReplaceSpec
     */
    public $hotReplaceSpec;

    /**
     * @var JobSpec[]
     */
    public $jobSpecs;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $userCommand;
    protected $_name = [
        'accessibility' => 'Accessibility',
        'description' => 'Description',
        'hotReplaceSpec' => 'HotReplaceSpec',
        'jobSpecs' => 'JobSpecs',
        'priority' => 'Priority',
        'userCommand' => 'UserCommand',
    ];

    public function validate()
    {
        if (null !== $this->hotReplaceSpec) {
            $this->hotReplaceSpec->validate();
        }
        if (\is_array($this->jobSpecs)) {
            Model::validateArray($this->jobSpecs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessibility) {
            $res['Accessibility'] = $this->accessibility;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->hotReplaceSpec) {
            $res['HotReplaceSpec'] = null !== $this->hotReplaceSpec ? $this->hotReplaceSpec->toArray($noStream) : $this->hotReplaceSpec;
        }

        if (null !== $this->jobSpecs) {
            if (\is_array($this->jobSpecs)) {
                $res['JobSpecs'] = [];
                $n1 = 0;
                foreach ($this->jobSpecs as $item1) {
                    $res['JobSpecs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->userCommand) {
            $res['UserCommand'] = $this->userCommand;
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
        if (isset($map['Accessibility'])) {
            $model->accessibility = $map['Accessibility'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['HotReplaceSpec'])) {
            $model->hotReplaceSpec = HotReplaceSpec::fromMap($map['HotReplaceSpec']);
        }

        if (isset($map['JobSpecs'])) {
            if (!empty($map['JobSpecs'])) {
                $model->jobSpecs = [];
                $n1 = 0;
                foreach ($map['JobSpecs'] as $item1) {
                    $model->jobSpecs[$n1] = JobSpec::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['UserCommand'])) {
            $model->userCommand = $map['UserCommand'];
        }

        return $model;
    }
}
