<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody\data;

use AlibabaCloud\Dara\Model;

class content extends Model
{
    /**
     * @var mixed
     */
    public $expect;

    /**
     * @var mixed
     */
    public $input;

    /**
     * @var mixed[]
     */
    public $parameters;

    /**
     * @var string[]
     */
    public $scriptRefs;

    /**
     * @var mixed[][]
     */
    public $steps;

    /**
     * @var mixed[][]
     */
    public $unitTests;
    protected $_name = [
        'expect' => 'Expect',
        'input' => 'Input',
        'parameters' => 'Parameters',
        'scriptRefs' => 'ScriptRefs',
        'steps' => 'Steps',
        'unitTests' => 'UnitTests',
    ];

    public function validate()
    {
        if (\is_array($this->parameters)) {
            Model::validateArray($this->parameters);
        }
        if (\is_array($this->scriptRefs)) {
            Model::validateArray($this->scriptRefs);
        }
        if (\is_array($this->steps)) {
            Model::validateArray($this->steps);
        }
        if (\is_array($this->unitTests)) {
            Model::validateArray($this->unitTests);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expect) {
            $res['Expect'] = $this->expect;
        }

        if (null !== $this->input) {
            $res['Input'] = $this->input;
        }

        if (null !== $this->parameters) {
            if (\is_array($this->parameters)) {
                $res['Parameters'] = [];
                foreach ($this->parameters as $key1 => $value1) {
                    $res['Parameters'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->scriptRefs) {
            if (\is_array($this->scriptRefs)) {
                $res['ScriptRefs'] = [];
                $n1 = 0;
                foreach ($this->scriptRefs as $item1) {
                    $res['ScriptRefs'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->steps) {
            if (\is_array($this->steps)) {
                $res['Steps'] = [];
                $n1 = 0;
                foreach ($this->steps as $item1) {
                    if (\is_array($item1)) {
                        $res['Steps'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Steps'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->unitTests) {
            if (\is_array($this->unitTests)) {
                $res['UnitTests'] = [];
                $n1 = 0;
                foreach ($this->unitTests as $item1) {
                    if (\is_array($item1)) {
                        $res['UnitTests'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['UnitTests'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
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
        if (isset($map['Expect'])) {
            $model->expect = $map['Expect'];
        }

        if (isset($map['Input'])) {
            $model->input = $map['Input'];
        }

        if (isset($map['Parameters'])) {
            if (!empty($map['Parameters'])) {
                $model->parameters = [];
                foreach ($map['Parameters'] as $key1 => $value1) {
                    $model->parameters[$key1] = $value1;
                }
            }
        }

        if (isset($map['ScriptRefs'])) {
            if (!empty($map['ScriptRefs'])) {
                $model->scriptRefs = [];
                $n1 = 0;
                foreach ($map['ScriptRefs'] as $item1) {
                    $model->scriptRefs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Steps'])) {
            if (!empty($map['Steps'])) {
                $model->steps = [];
                $n1 = 0;
                foreach ($map['Steps'] as $item1) {
                    if (!empty($item1)) {
                        $model->steps[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->steps[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['UnitTests'])) {
            if (!empty($map['UnitTests'])) {
                $model->unitTests = [];
                $n1 = 0;
                foreach ($map['UnitTests'] as $item1) {
                    if (!empty($item1)) {
                        $model->unitTests[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->unitTests[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
