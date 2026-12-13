<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceRequest\serverlessConfiguration\rules;

class serverlessConfiguration extends Model
{
    /**
     * @var float
     */
    public $dnBaselinePcu;

    /**
     * @var float
     */
    public $dnMaxPcu;

    /**
     * @var string
     */
    public $ruleTemplateVersion;

    /**
     * @var rules[]
     */
    public $rules;

    /**
     * @var string
     */
    public $serverlessMode;
    protected $_name = [
        'dnBaselinePcu' => 'DnBaselinePcu',
        'dnMaxPcu' => 'DnMaxPcu',
        'ruleTemplateVersion' => 'RuleTemplateVersion',
        'rules' => 'Rules',
        'serverlessMode' => 'ServerlessMode',
    ];

    public function validate()
    {
        if (\is_array($this->rules)) {
            Model::validateArray($this->rules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dnBaselinePcu) {
            $res['DnBaselinePcu'] = $this->dnBaselinePcu;
        }

        if (null !== $this->dnMaxPcu) {
            $res['DnMaxPcu'] = $this->dnMaxPcu;
        }

        if (null !== $this->ruleTemplateVersion) {
            $res['RuleTemplateVersion'] = $this->ruleTemplateVersion;
        }

        if (null !== $this->rules) {
            if (\is_array($this->rules)) {
                $res['Rules'] = [];
                $n1 = 0;
                foreach ($this->rules as $item1) {
                    $res['Rules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->serverlessMode) {
            $res['ServerlessMode'] = $this->serverlessMode;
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
        if (isset($map['DnBaselinePcu'])) {
            $model->dnBaselinePcu = $map['DnBaselinePcu'];
        }

        if (isset($map['DnMaxPcu'])) {
            $model->dnMaxPcu = $map['DnMaxPcu'];
        }

        if (isset($map['RuleTemplateVersion'])) {
            $model->ruleTemplateVersion = $map['RuleTemplateVersion'];
        }

        if (isset($map['Rules'])) {
            if (!empty($map['Rules'])) {
                $model->rules = [];
                $n1 = 0;
                foreach ($map['Rules'] as $item1) {
                    $model->rules[$n1] = rules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ServerlessMode'])) {
            $model->serverlessMode = $map['ServerlessMode'];
        }

        return $model;
    }
}
