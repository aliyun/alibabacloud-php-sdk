<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProviderTemplatesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProviderTemplatesResponseBody\data\modelTemplates;

class data extends Model
{
    /**
     * @var string
     */
    public $config;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $enableWuyingProxy;

    /**
     * @var int
     */
    public $modelCount;

    /**
     * @var modelTemplates[]
     */
    public $modelTemplates;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $providerName;

    /**
     * @var string
     */
    public $providerTemplateId;

    /**
     * @var string
     */
    public $providerType;

    /**
     * @var bool
     */
    public $supportConnectionTest;

    /**
     * @var string
     */
    public $wuyingProviderKey;
    protected $_name = [
        'config' => 'Config',
        'description' => 'Description',
        'enableWuyingProxy' => 'EnableWuyingProxy',
        'modelCount' => 'ModelCount',
        'modelTemplates' => 'ModelTemplates',
        'name' => 'Name',
        'providerName' => 'ProviderName',
        'providerTemplateId' => 'ProviderTemplateId',
        'providerType' => 'ProviderType',
        'supportConnectionTest' => 'SupportConnectionTest',
        'wuyingProviderKey' => 'WuyingProviderKey',
    ];

    public function validate()
    {
        if (\is_array($this->modelTemplates)) {
            Model::validateArray($this->modelTemplates);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->config) {
            $res['Config'] = $this->config;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->enableWuyingProxy) {
            $res['EnableWuyingProxy'] = $this->enableWuyingProxy;
        }

        if (null !== $this->modelCount) {
            $res['ModelCount'] = $this->modelCount;
        }

        if (null !== $this->modelTemplates) {
            if (\is_array($this->modelTemplates)) {
                $res['ModelTemplates'] = [];
                $n1 = 0;
                foreach ($this->modelTemplates as $item1) {
                    $res['ModelTemplates'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->providerName) {
            $res['ProviderName'] = $this->providerName;
        }

        if (null !== $this->providerTemplateId) {
            $res['ProviderTemplateId'] = $this->providerTemplateId;
        }

        if (null !== $this->providerType) {
            $res['ProviderType'] = $this->providerType;
        }

        if (null !== $this->supportConnectionTest) {
            $res['SupportConnectionTest'] = $this->supportConnectionTest;
        }

        if (null !== $this->wuyingProviderKey) {
            $res['WuyingProviderKey'] = $this->wuyingProviderKey;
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
        if (isset($map['Config'])) {
            $model->config = $map['Config'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EnableWuyingProxy'])) {
            $model->enableWuyingProxy = $map['EnableWuyingProxy'];
        }

        if (isset($map['ModelCount'])) {
            $model->modelCount = $map['ModelCount'];
        }

        if (isset($map['ModelTemplates'])) {
            if (!empty($map['ModelTemplates'])) {
                $model->modelTemplates = [];
                $n1 = 0;
                foreach ($map['ModelTemplates'] as $item1) {
                    $model->modelTemplates[$n1] = modelTemplates::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ProviderName'])) {
            $model->providerName = $map['ProviderName'];
        }

        if (isset($map['ProviderTemplateId'])) {
            $model->providerTemplateId = $map['ProviderTemplateId'];
        }

        if (isset($map['ProviderType'])) {
            $model->providerType = $map['ProviderType'];
        }

        if (isset($map['SupportConnectionTest'])) {
            $model->supportConnectionTest = $map['SupportConnectionTest'];
        }

        if (isset($map['WuyingProviderKey'])) {
            $model->wuyingProviderKey = $map['WuyingProviderKey'];
        }

        return $model;
    }
}
