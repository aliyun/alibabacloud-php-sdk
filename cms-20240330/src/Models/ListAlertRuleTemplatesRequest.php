<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertRuleTemplatesRequest extends Model
{
    /**
     * @var string
     */
    public $alertRuleTemplateId;

    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var bool
     */
    public $includeDetails;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'alertRuleTemplateId' => 'alertRuleTemplateId',
        'bizSource' => 'bizSource',
        'includeDetails' => 'includeDetails',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleTemplateId) {
            $res['alertRuleTemplateId'] = $this->alertRuleTemplateId;
        }

        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->includeDetails) {
            $res['includeDetails'] = $this->includeDetails;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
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
        if (isset($map['alertRuleTemplateId'])) {
            $model->alertRuleTemplateId = $map['alertRuleTemplateId'];
        }

        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['includeDetails'])) {
            $model->includeDetails = $map['includeDetails'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        return $model;
    }
}
