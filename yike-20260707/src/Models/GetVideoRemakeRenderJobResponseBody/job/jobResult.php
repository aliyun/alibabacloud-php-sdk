<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoRemakeRenderJobResponseBody\job;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoRemakeRenderJobResponseBody\job\jobResult\output;

class jobResult extends Model
{
    /**
     * @var string
     */
    public $comprehensionResult;

    /**
     * @var output
     */
    public $output;

    /**
     * @var string
     */
    public $scriptResult;
    protected $_name = [
        'comprehensionResult' => 'ComprehensionResult',
        'output' => 'Output',
        'scriptResult' => 'ScriptResult',
    ];

    public function validate()
    {
        if (null !== $this->output) {
            $this->output->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->comprehensionResult) {
            $res['ComprehensionResult'] = $this->comprehensionResult;
        }

        if (null !== $this->output) {
            $res['Output'] = null !== $this->output ? $this->output->toArray($noStream) : $this->output;
        }

        if (null !== $this->scriptResult) {
            $res['ScriptResult'] = $this->scriptResult;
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
        if (isset($map['ComprehensionResult'])) {
            $model->comprehensionResult = $map['ComprehensionResult'];
        }

        if (isset($map['Output'])) {
            $model->output = output::fromMap($map['Output']);
        }

        if (isset($map['ScriptResult'])) {
            $model->scriptResult = $map['ScriptResult'];
        }

        return $model;
    }
}
