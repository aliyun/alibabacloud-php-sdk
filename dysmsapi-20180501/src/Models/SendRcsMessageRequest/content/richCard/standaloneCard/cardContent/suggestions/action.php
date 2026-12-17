<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action\createCalendarEventAction;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action\dialAction;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action\openUrlAction;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action\viewLocationAction;

class action extends Model
{
    /**
     * @var createCalendarEventAction
     */
    public $createCalendarEventAction;

    /**
     * @var dialAction
     */
    public $dialAction;

    /**
     * @var string
     */
    public $fallbackUrl;

    /**
     * @var openUrlAction
     */
    public $openUrlAction;

    /**
     * @var string
     */
    public $postbackData;

    /**
     * @var mixed[]
     */
    public $shareLocationAction;

    /**
     * @var string
     */
    public $text;

    /**
     * @var viewLocationAction
     */
    public $viewLocationAction;
    protected $_name = [
        'createCalendarEventAction' => 'CreateCalendarEventAction',
        'dialAction' => 'DialAction',
        'fallbackUrl' => 'FallbackUrl',
        'openUrlAction' => 'OpenUrlAction',
        'postbackData' => 'PostbackData',
        'shareLocationAction' => 'ShareLocationAction',
        'text' => 'Text',
        'viewLocationAction' => 'ViewLocationAction',
    ];

    public function validate()
    {
        if (null !== $this->createCalendarEventAction) {
            $this->createCalendarEventAction->validate();
        }
        if (null !== $this->dialAction) {
            $this->dialAction->validate();
        }
        if (null !== $this->openUrlAction) {
            $this->openUrlAction->validate();
        }
        if (\is_array($this->shareLocationAction)) {
            Model::validateArray($this->shareLocationAction);
        }
        if (null !== $this->viewLocationAction) {
            $this->viewLocationAction->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createCalendarEventAction) {
            $res['CreateCalendarEventAction'] = null !== $this->createCalendarEventAction ? $this->createCalendarEventAction->toArray($noStream) : $this->createCalendarEventAction;
        }

        if (null !== $this->dialAction) {
            $res['DialAction'] = null !== $this->dialAction ? $this->dialAction->toArray($noStream) : $this->dialAction;
        }

        if (null !== $this->fallbackUrl) {
            $res['FallbackUrl'] = $this->fallbackUrl;
        }

        if (null !== $this->openUrlAction) {
            $res['OpenUrlAction'] = null !== $this->openUrlAction ? $this->openUrlAction->toArray($noStream) : $this->openUrlAction;
        }

        if (null !== $this->postbackData) {
            $res['PostbackData'] = $this->postbackData;
        }

        if (null !== $this->shareLocationAction) {
            if (\is_array($this->shareLocationAction)) {
                $res['ShareLocationAction'] = [];
                foreach ($this->shareLocationAction as $key1 => $value1) {
                    $res['ShareLocationAction'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->text) {
            $res['Text'] = $this->text;
        }

        if (null !== $this->viewLocationAction) {
            $res['ViewLocationAction'] = null !== $this->viewLocationAction ? $this->viewLocationAction->toArray($noStream) : $this->viewLocationAction;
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
        if (isset($map['CreateCalendarEventAction'])) {
            $model->createCalendarEventAction = createCalendarEventAction::fromMap($map['CreateCalendarEventAction']);
        }

        if (isset($map['DialAction'])) {
            $model->dialAction = dialAction::fromMap($map['DialAction']);
        }

        if (isset($map['FallbackUrl'])) {
            $model->fallbackUrl = $map['FallbackUrl'];
        }

        if (isset($map['OpenUrlAction'])) {
            $model->openUrlAction = openUrlAction::fromMap($map['OpenUrlAction']);
        }

        if (isset($map['PostbackData'])) {
            $model->postbackData = $map['PostbackData'];
        }

        if (isset($map['ShareLocationAction'])) {
            if (!empty($map['ShareLocationAction'])) {
                $model->shareLocationAction = [];
                foreach ($map['ShareLocationAction'] as $key1 => $value1) {
                    $model->shareLocationAction[$key1] = $value1;
                }
            }
        }

        if (isset($map['Text'])) {
            $model->text = $map['Text'];
        }

        if (isset($map['ViewLocationAction'])) {
            $model->viewLocationAction = viewLocationAction::fromMap($map['ViewLocationAction']);
        }

        return $model;
    }
}
