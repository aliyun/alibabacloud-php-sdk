<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponseBody\module\billing;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponseBody\module\languages;

class module extends Model
{
    /**
     * @var billing
     */
    public $billing;

    /**
     * @var string
     */
    public $displayMode;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var languages[]
     */
    public $languages;

    /**
     * @var bool
     */
    public $skipBotTranslate;

    /**
     * @var string
     */
    public $sourceLanguage;

    /**
     * @var string[]
     */
    public $targetLanguages;

    /**
     * @var string
     */
    public $targetSelector;
    protected $_name = [
        'billing' => 'Billing',
        'displayMode' => 'DisplayMode',
        'enabled' => 'Enabled',
        'languages' => 'Languages',
        'skipBotTranslate' => 'SkipBotTranslate',
        'sourceLanguage' => 'SourceLanguage',
        'targetLanguages' => 'TargetLanguages',
        'targetSelector' => 'TargetSelector',
    ];

    public function validate()
    {
        if (null !== $this->billing) {
            $this->billing->validate();
        }
        if (\is_array($this->languages)) {
            Model::validateArray($this->languages);
        }
        if (\is_array($this->targetLanguages)) {
            Model::validateArray($this->targetLanguages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->billing) {
            $res['Billing'] = null !== $this->billing ? $this->billing->toArray($noStream) : $this->billing;
        }

        if (null !== $this->displayMode) {
            $res['DisplayMode'] = $this->displayMode;
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->languages) {
            if (\is_array($this->languages)) {
                $res['Languages'] = [];
                $n1 = 0;
                foreach ($this->languages as $item1) {
                    $res['Languages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->skipBotTranslate) {
            $res['SkipBotTranslate'] = $this->skipBotTranslate;
        }

        if (null !== $this->sourceLanguage) {
            $res['SourceLanguage'] = $this->sourceLanguage;
        }

        if (null !== $this->targetLanguages) {
            if (\is_array($this->targetLanguages)) {
                $res['TargetLanguages'] = [];
                $n1 = 0;
                foreach ($this->targetLanguages as $item1) {
                    $res['TargetLanguages'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetSelector) {
            $res['TargetSelector'] = $this->targetSelector;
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
        if (isset($map['Billing'])) {
            $model->billing = billing::fromMap($map['Billing']);
        }

        if (isset($map['DisplayMode'])) {
            $model->displayMode = $map['DisplayMode'];
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['Languages'])) {
            if (!empty($map['Languages'])) {
                $model->languages = [];
                $n1 = 0;
                foreach ($map['Languages'] as $item1) {
                    $model->languages[$n1] = languages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SkipBotTranslate'])) {
            $model->skipBotTranslate = $map['SkipBotTranslate'];
        }

        if (isset($map['SourceLanguage'])) {
            $model->sourceLanguage = $map['SourceLanguage'];
        }

        if (isset($map['TargetLanguages'])) {
            if (!empty($map['TargetLanguages'])) {
                $model->targetLanguages = [];
                $n1 = 0;
                foreach ($map['TargetLanguages'] as $item1) {
                    $model->targetLanguages[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetSelector'])) {
            $model->targetSelector = $map['TargetSelector'];
        }

        return $model;
    }
}
