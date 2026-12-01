<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\ReflectEntityPortraitResponseBody\citations;

class ReflectEntityPortraitResponseBody extends Model
{
    /**
     * @var string
     */
    public $answer;

    /**
     * @var citations
     */
    public $citations;

    /**
     * @var mixed[]
     */
    public $structuredOutput;

    /**
     * @var bool
     */
    public $ungroundedWarning;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'answer' => 'answer',
        'citations' => 'citations',
        'structuredOutput' => 'structuredOutput',
        'ungroundedWarning' => 'ungroundedWarning',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (null !== $this->citations) {
            $this->citations->validate();
        }
        if (\is_array($this->structuredOutput)) {
            Model::validateArray($this->structuredOutput);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->answer) {
            $res['answer'] = $this->answer;
        }

        if (null !== $this->citations) {
            $res['citations'] = null !== $this->citations ? $this->citations->toArray($noStream) : $this->citations;
        }

        if (null !== $this->structuredOutput) {
            if (\is_array($this->structuredOutput)) {
                $res['structuredOutput'] = [];
                foreach ($this->structuredOutput as $key1 => $value1) {
                    $res['structuredOutput'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->ungroundedWarning) {
            $res['ungroundedWarning'] = $this->ungroundedWarning;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['answer'])) {
            $model->answer = $map['answer'];
        }

        if (isset($map['citations'])) {
            $model->citations = citations::fromMap($map['citations']);
        }

        if (isset($map['structuredOutput'])) {
            if (!empty($map['structuredOutput'])) {
                $model->structuredOutput = [];
                foreach ($map['structuredOutput'] as $key1 => $value1) {
                    $model->structuredOutput[$key1] = $value1;
                }
            }
        }

        if (isset($map['ungroundedWarning'])) {
            $model->ungroundedWarning = $map['ungroundedWarning'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
