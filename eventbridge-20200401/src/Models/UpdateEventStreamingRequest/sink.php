<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkAgentCoreKnowledgeBaseParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkAgentMQKnowledgeBaseParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkAgentRunParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkApiDestinationParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkBaiLianParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkDataWorksTriggerParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkKnowledgeBaseParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkLingqueKnowledgeBaseParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkMQTTParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkOSSParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkRabbitMQMetaParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkRabbitMQMsgSyncParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkApacheKafkaParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkApacheRocketMQCheckpointParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkCustomizedKafkaConnectorParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkCustomizedKafkaParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkDashVectorParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkDataHubParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkDorisParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkEventHouseParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkFcParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkFnfParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkKafkaParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkMNSParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkOpenSourceRabbitMQParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkPrometheusParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkRabbitMQParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkRocketMQCheckpointParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkRocketMQParameters;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\UpdateEventStreamingRequest\sink\sinkSLSParameters;

class sink extends Model
{
    /**
     * @var SinkAgentCoreKnowledgeBaseParameters
     */
    public $sinkAgentCoreKnowledgeBaseParameters;

    /**
     * @var SinkAgentMQKnowledgeBaseParameters
     */
    public $sinkAgentMQKnowledgeBaseParameters;

    /**
     * @var SinkAgentRunParameters
     */
    public $sinkAgentRunParameters;

    /**
     * @var sinkApacheKafkaParameters
     */
    public $sinkApacheKafkaParameters;

    /**
     * @var sinkApacheRocketMQCheckpointParameters
     */
    public $sinkApacheRocketMQCheckpointParameters;

    /**
     * @var SinkApiDestinationParameters
     */
    public $sinkApiDestinationParameters;

    /**
     * @var SinkBaiLianParameters
     */
    public $sinkBaiLianParameters;

    /**
     * @var sinkCustomizedKafkaConnectorParameters
     */
    public $sinkCustomizedKafkaConnectorParameters;

    /**
     * @var sinkCustomizedKafkaParameters
     */
    public $sinkCustomizedKafkaParameters;

    /**
     * @var sinkDashVectorParameters
     */
    public $sinkDashVectorParameters;

    /**
     * @var sinkDataHubParameters
     */
    public $sinkDataHubParameters;

    /**
     * @var SinkDataWorksTriggerParameters
     */
    public $sinkDataWorksTriggerParameters;

    /**
     * @var sinkDorisParameters
     */
    public $sinkDorisParameters;

    /**
     * @var sinkEventHouseParameters
     */
    public $sinkEventHouseParameters;

    /**
     * @var sinkFcParameters
     */
    public $sinkFcParameters;

    /**
     * @var sinkFnfParameters
     */
    public $sinkFnfParameters;

    /**
     * @var SinkHttpsParameters
     */
    public $sinkHttpsParameters;

    /**
     * @var sinkKafkaParameters
     */
    public $sinkKafkaParameters;

    /**
     * @var SinkKnowledgeBaseParameters
     */
    public $sinkKnowledgeBaseParameters;

    /**
     * @var SinkLingqueKnowledgeBaseParameters
     */
    public $sinkLingqueKnowledgeBaseParameters;

    /**
     * @var sinkMNSParameters
     */
    public $sinkMNSParameters;

    /**
     * @var SinkMQTTParameters
     */
    public $sinkMQTTParameters;

    /**
     * @var SinkOSSParameters
     */
    public $sinkOSSParameters;

    /**
     * @var sinkOpenSourceRabbitMQParameters
     */
    public $sinkOpenSourceRabbitMQParameters;

    /**
     * @var sinkPrometheusParameters
     */
    public $sinkPrometheusParameters;

    /**
     * @var SinkRabbitMQMetaParameters
     */
    public $sinkRabbitMQMetaParameters;

    /**
     * @var SinkRabbitMQMsgSyncParameters
     */
    public $sinkRabbitMQMsgSyncParameters;

    /**
     * @var sinkRabbitMQParameters
     */
    public $sinkRabbitMQParameters;

    /**
     * @var sinkRocketMQCheckpointParameters
     */
    public $sinkRocketMQCheckpointParameters;

    /**
     * @var sinkRocketMQParameters
     */
    public $sinkRocketMQParameters;

    /**
     * @var sinkSLSParameters
     */
    public $sinkSLSParameters;
    protected $_name = [
        'sinkAgentCoreKnowledgeBaseParameters' => 'SinkAgentCoreKnowledgeBaseParameters',
        'sinkAgentMQKnowledgeBaseParameters' => 'SinkAgentMQKnowledgeBaseParameters',
        'sinkAgentRunParameters' => 'SinkAgentRunParameters',
        'sinkApacheKafkaParameters' => 'SinkApacheKafkaParameters',
        'sinkApacheRocketMQCheckpointParameters' => 'SinkApacheRocketMQCheckpointParameters',
        'sinkApiDestinationParameters' => 'SinkApiDestinationParameters',
        'sinkBaiLianParameters' => 'SinkBaiLianParameters',
        'sinkCustomizedKafkaConnectorParameters' => 'SinkCustomizedKafkaConnectorParameters',
        'sinkCustomizedKafkaParameters' => 'SinkCustomizedKafkaParameters',
        'sinkDashVectorParameters' => 'SinkDashVectorParameters',
        'sinkDataHubParameters' => 'SinkDataHubParameters',
        'sinkDataWorksTriggerParameters' => 'SinkDataWorksTriggerParameters',
        'sinkDorisParameters' => 'SinkDorisParameters',
        'sinkEventHouseParameters' => 'SinkEventHouseParameters',
        'sinkFcParameters' => 'SinkFcParameters',
        'sinkFnfParameters' => 'SinkFnfParameters',
        'sinkHttpsParameters' => 'SinkHttpsParameters',
        'sinkKafkaParameters' => 'SinkKafkaParameters',
        'sinkKnowledgeBaseParameters' => 'SinkKnowledgeBaseParameters',
        'sinkLingqueKnowledgeBaseParameters' => 'SinkLingqueKnowledgeBaseParameters',
        'sinkMNSParameters' => 'SinkMNSParameters',
        'sinkMQTTParameters' => 'SinkMQTTParameters',
        'sinkOSSParameters' => 'SinkOSSParameters',
        'sinkOpenSourceRabbitMQParameters' => 'SinkOpenSourceRabbitMQParameters',
        'sinkPrometheusParameters' => 'SinkPrometheusParameters',
        'sinkRabbitMQMetaParameters' => 'SinkRabbitMQMetaParameters',
        'sinkRabbitMQMsgSyncParameters' => 'SinkRabbitMQMsgSyncParameters',
        'sinkRabbitMQParameters' => 'SinkRabbitMQParameters',
        'sinkRocketMQCheckpointParameters' => 'SinkRocketMQCheckpointParameters',
        'sinkRocketMQParameters' => 'SinkRocketMQParameters',
        'sinkSLSParameters' => 'SinkSLSParameters',
    ];

    public function validate()
    {
        if (null !== $this->sinkAgentCoreKnowledgeBaseParameters) {
            $this->sinkAgentCoreKnowledgeBaseParameters->validate();
        }
        if (null !== $this->sinkAgentMQKnowledgeBaseParameters) {
            $this->sinkAgentMQKnowledgeBaseParameters->validate();
        }
        if (null !== $this->sinkAgentRunParameters) {
            $this->sinkAgentRunParameters->validate();
        }
        if (null !== $this->sinkApacheKafkaParameters) {
            $this->sinkApacheKafkaParameters->validate();
        }
        if (null !== $this->sinkApacheRocketMQCheckpointParameters) {
            $this->sinkApacheRocketMQCheckpointParameters->validate();
        }
        if (null !== $this->sinkApiDestinationParameters) {
            $this->sinkApiDestinationParameters->validate();
        }
        if (null !== $this->sinkBaiLianParameters) {
            $this->sinkBaiLianParameters->validate();
        }
        if (null !== $this->sinkCustomizedKafkaConnectorParameters) {
            $this->sinkCustomizedKafkaConnectorParameters->validate();
        }
        if (null !== $this->sinkCustomizedKafkaParameters) {
            $this->sinkCustomizedKafkaParameters->validate();
        }
        if (null !== $this->sinkDashVectorParameters) {
            $this->sinkDashVectorParameters->validate();
        }
        if (null !== $this->sinkDataHubParameters) {
            $this->sinkDataHubParameters->validate();
        }
        if (null !== $this->sinkDataWorksTriggerParameters) {
            $this->sinkDataWorksTriggerParameters->validate();
        }
        if (null !== $this->sinkDorisParameters) {
            $this->sinkDorisParameters->validate();
        }
        if (null !== $this->sinkEventHouseParameters) {
            $this->sinkEventHouseParameters->validate();
        }
        if (null !== $this->sinkFcParameters) {
            $this->sinkFcParameters->validate();
        }
        if (null !== $this->sinkFnfParameters) {
            $this->sinkFnfParameters->validate();
        }
        if (null !== $this->sinkHttpsParameters) {
            $this->sinkHttpsParameters->validate();
        }
        if (null !== $this->sinkKafkaParameters) {
            $this->sinkKafkaParameters->validate();
        }
        if (null !== $this->sinkKnowledgeBaseParameters) {
            $this->sinkKnowledgeBaseParameters->validate();
        }
        if (null !== $this->sinkLingqueKnowledgeBaseParameters) {
            $this->sinkLingqueKnowledgeBaseParameters->validate();
        }
        if (null !== $this->sinkMNSParameters) {
            $this->sinkMNSParameters->validate();
        }
        if (null !== $this->sinkMQTTParameters) {
            $this->sinkMQTTParameters->validate();
        }
        if (null !== $this->sinkOSSParameters) {
            $this->sinkOSSParameters->validate();
        }
        if (null !== $this->sinkOpenSourceRabbitMQParameters) {
            $this->sinkOpenSourceRabbitMQParameters->validate();
        }
        if (null !== $this->sinkPrometheusParameters) {
            $this->sinkPrometheusParameters->validate();
        }
        if (null !== $this->sinkRabbitMQMetaParameters) {
            $this->sinkRabbitMQMetaParameters->validate();
        }
        if (null !== $this->sinkRabbitMQMsgSyncParameters) {
            $this->sinkRabbitMQMsgSyncParameters->validate();
        }
        if (null !== $this->sinkRabbitMQParameters) {
            $this->sinkRabbitMQParameters->validate();
        }
        if (null !== $this->sinkRocketMQCheckpointParameters) {
            $this->sinkRocketMQCheckpointParameters->validate();
        }
        if (null !== $this->sinkRocketMQParameters) {
            $this->sinkRocketMQParameters->validate();
        }
        if (null !== $this->sinkSLSParameters) {
            $this->sinkSLSParameters->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->sinkAgentCoreKnowledgeBaseParameters) {
            $res['SinkAgentCoreKnowledgeBaseParameters'] = null !== $this->sinkAgentCoreKnowledgeBaseParameters ? $this->sinkAgentCoreKnowledgeBaseParameters->toArray($noStream) : $this->sinkAgentCoreKnowledgeBaseParameters;
        }

        if (null !== $this->sinkAgentMQKnowledgeBaseParameters) {
            $res['SinkAgentMQKnowledgeBaseParameters'] = null !== $this->sinkAgentMQKnowledgeBaseParameters ? $this->sinkAgentMQKnowledgeBaseParameters->toArray($noStream) : $this->sinkAgentMQKnowledgeBaseParameters;
        }

        if (null !== $this->sinkAgentRunParameters) {
            $res['SinkAgentRunParameters'] = null !== $this->sinkAgentRunParameters ? $this->sinkAgentRunParameters->toArray($noStream) : $this->sinkAgentRunParameters;
        }

        if (null !== $this->sinkApacheKafkaParameters) {
            $res['SinkApacheKafkaParameters'] = null !== $this->sinkApacheKafkaParameters ? $this->sinkApacheKafkaParameters->toArray($noStream) : $this->sinkApacheKafkaParameters;
        }

        if (null !== $this->sinkApacheRocketMQCheckpointParameters) {
            $res['SinkApacheRocketMQCheckpointParameters'] = null !== $this->sinkApacheRocketMQCheckpointParameters ? $this->sinkApacheRocketMQCheckpointParameters->toArray($noStream) : $this->sinkApacheRocketMQCheckpointParameters;
        }

        if (null !== $this->sinkApiDestinationParameters) {
            $res['SinkApiDestinationParameters'] = null !== $this->sinkApiDestinationParameters ? $this->sinkApiDestinationParameters->toArray($noStream) : $this->sinkApiDestinationParameters;
        }

        if (null !== $this->sinkBaiLianParameters) {
            $res['SinkBaiLianParameters'] = null !== $this->sinkBaiLianParameters ? $this->sinkBaiLianParameters->toArray($noStream) : $this->sinkBaiLianParameters;
        }

        if (null !== $this->sinkCustomizedKafkaConnectorParameters) {
            $res['SinkCustomizedKafkaConnectorParameters'] = null !== $this->sinkCustomizedKafkaConnectorParameters ? $this->sinkCustomizedKafkaConnectorParameters->toArray($noStream) : $this->sinkCustomizedKafkaConnectorParameters;
        }

        if (null !== $this->sinkCustomizedKafkaParameters) {
            $res['SinkCustomizedKafkaParameters'] = null !== $this->sinkCustomizedKafkaParameters ? $this->sinkCustomizedKafkaParameters->toArray($noStream) : $this->sinkCustomizedKafkaParameters;
        }

        if (null !== $this->sinkDashVectorParameters) {
            $res['SinkDashVectorParameters'] = null !== $this->sinkDashVectorParameters ? $this->sinkDashVectorParameters->toArray($noStream) : $this->sinkDashVectorParameters;
        }

        if (null !== $this->sinkDataHubParameters) {
            $res['SinkDataHubParameters'] = null !== $this->sinkDataHubParameters ? $this->sinkDataHubParameters->toArray($noStream) : $this->sinkDataHubParameters;
        }

        if (null !== $this->sinkDataWorksTriggerParameters) {
            $res['SinkDataWorksTriggerParameters'] = null !== $this->sinkDataWorksTriggerParameters ? $this->sinkDataWorksTriggerParameters->toArray($noStream) : $this->sinkDataWorksTriggerParameters;
        }

        if (null !== $this->sinkDorisParameters) {
            $res['SinkDorisParameters'] = null !== $this->sinkDorisParameters ? $this->sinkDorisParameters->toArray($noStream) : $this->sinkDorisParameters;
        }

        if (null !== $this->sinkEventHouseParameters) {
            $res['SinkEventHouseParameters'] = null !== $this->sinkEventHouseParameters ? $this->sinkEventHouseParameters->toArray($noStream) : $this->sinkEventHouseParameters;
        }

        if (null !== $this->sinkFcParameters) {
            $res['SinkFcParameters'] = null !== $this->sinkFcParameters ? $this->sinkFcParameters->toArray($noStream) : $this->sinkFcParameters;
        }

        if (null !== $this->sinkFnfParameters) {
            $res['SinkFnfParameters'] = null !== $this->sinkFnfParameters ? $this->sinkFnfParameters->toArray($noStream) : $this->sinkFnfParameters;
        }

        if (null !== $this->sinkHttpsParameters) {
            $res['SinkHttpsParameters'] = null !== $this->sinkHttpsParameters ? $this->sinkHttpsParameters->toArray($noStream) : $this->sinkHttpsParameters;
        }

        if (null !== $this->sinkKafkaParameters) {
            $res['SinkKafkaParameters'] = null !== $this->sinkKafkaParameters ? $this->sinkKafkaParameters->toArray($noStream) : $this->sinkKafkaParameters;
        }

        if (null !== $this->sinkKnowledgeBaseParameters) {
            $res['SinkKnowledgeBaseParameters'] = null !== $this->sinkKnowledgeBaseParameters ? $this->sinkKnowledgeBaseParameters->toArray($noStream) : $this->sinkKnowledgeBaseParameters;
        }

        if (null !== $this->sinkLingqueKnowledgeBaseParameters) {
            $res['SinkLingqueKnowledgeBaseParameters'] = null !== $this->sinkLingqueKnowledgeBaseParameters ? $this->sinkLingqueKnowledgeBaseParameters->toArray($noStream) : $this->sinkLingqueKnowledgeBaseParameters;
        }

        if (null !== $this->sinkMNSParameters) {
            $res['SinkMNSParameters'] = null !== $this->sinkMNSParameters ? $this->sinkMNSParameters->toArray($noStream) : $this->sinkMNSParameters;
        }

        if (null !== $this->sinkMQTTParameters) {
            $res['SinkMQTTParameters'] = null !== $this->sinkMQTTParameters ? $this->sinkMQTTParameters->toArray($noStream) : $this->sinkMQTTParameters;
        }

        if (null !== $this->sinkOSSParameters) {
            $res['SinkOSSParameters'] = null !== $this->sinkOSSParameters ? $this->sinkOSSParameters->toArray($noStream) : $this->sinkOSSParameters;
        }

        if (null !== $this->sinkOpenSourceRabbitMQParameters) {
            $res['SinkOpenSourceRabbitMQParameters'] = null !== $this->sinkOpenSourceRabbitMQParameters ? $this->sinkOpenSourceRabbitMQParameters->toArray($noStream) : $this->sinkOpenSourceRabbitMQParameters;
        }

        if (null !== $this->sinkPrometheusParameters) {
            $res['SinkPrometheusParameters'] = null !== $this->sinkPrometheusParameters ? $this->sinkPrometheusParameters->toArray($noStream) : $this->sinkPrometheusParameters;
        }

        if (null !== $this->sinkRabbitMQMetaParameters) {
            $res['SinkRabbitMQMetaParameters'] = null !== $this->sinkRabbitMQMetaParameters ? $this->sinkRabbitMQMetaParameters->toArray($noStream) : $this->sinkRabbitMQMetaParameters;
        }

        if (null !== $this->sinkRabbitMQMsgSyncParameters) {
            $res['SinkRabbitMQMsgSyncParameters'] = null !== $this->sinkRabbitMQMsgSyncParameters ? $this->sinkRabbitMQMsgSyncParameters->toArray($noStream) : $this->sinkRabbitMQMsgSyncParameters;
        }

        if (null !== $this->sinkRabbitMQParameters) {
            $res['SinkRabbitMQParameters'] = null !== $this->sinkRabbitMQParameters ? $this->sinkRabbitMQParameters->toArray($noStream) : $this->sinkRabbitMQParameters;
        }

        if (null !== $this->sinkRocketMQCheckpointParameters) {
            $res['SinkRocketMQCheckpointParameters'] = null !== $this->sinkRocketMQCheckpointParameters ? $this->sinkRocketMQCheckpointParameters->toArray($noStream) : $this->sinkRocketMQCheckpointParameters;
        }

        if (null !== $this->sinkRocketMQParameters) {
            $res['SinkRocketMQParameters'] = null !== $this->sinkRocketMQParameters ? $this->sinkRocketMQParameters->toArray($noStream) : $this->sinkRocketMQParameters;
        }

        if (null !== $this->sinkSLSParameters) {
            $res['SinkSLSParameters'] = null !== $this->sinkSLSParameters ? $this->sinkSLSParameters->toArray($noStream) : $this->sinkSLSParameters;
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
        if (isset($map['SinkAgentCoreKnowledgeBaseParameters'])) {
            $model->sinkAgentCoreKnowledgeBaseParameters = SinkAgentCoreKnowledgeBaseParameters::fromMap($map['SinkAgentCoreKnowledgeBaseParameters']);
        }

        if (isset($map['SinkAgentMQKnowledgeBaseParameters'])) {
            $model->sinkAgentMQKnowledgeBaseParameters = SinkAgentMQKnowledgeBaseParameters::fromMap($map['SinkAgentMQKnowledgeBaseParameters']);
        }

        if (isset($map['SinkAgentRunParameters'])) {
            $model->sinkAgentRunParameters = SinkAgentRunParameters::fromMap($map['SinkAgentRunParameters']);
        }

        if (isset($map['SinkApacheKafkaParameters'])) {
            $model->sinkApacheKafkaParameters = sinkApacheKafkaParameters::fromMap($map['SinkApacheKafkaParameters']);
        }

        if (isset($map['SinkApacheRocketMQCheckpointParameters'])) {
            $model->sinkApacheRocketMQCheckpointParameters = sinkApacheRocketMQCheckpointParameters::fromMap($map['SinkApacheRocketMQCheckpointParameters']);
        }

        if (isset($map['SinkApiDestinationParameters'])) {
            $model->sinkApiDestinationParameters = SinkApiDestinationParameters::fromMap($map['SinkApiDestinationParameters']);
        }

        if (isset($map['SinkBaiLianParameters'])) {
            $model->sinkBaiLianParameters = SinkBaiLianParameters::fromMap($map['SinkBaiLianParameters']);
        }

        if (isset($map['SinkCustomizedKafkaConnectorParameters'])) {
            $model->sinkCustomizedKafkaConnectorParameters = sinkCustomizedKafkaConnectorParameters::fromMap($map['SinkCustomizedKafkaConnectorParameters']);
        }

        if (isset($map['SinkCustomizedKafkaParameters'])) {
            $model->sinkCustomizedKafkaParameters = sinkCustomizedKafkaParameters::fromMap($map['SinkCustomizedKafkaParameters']);
        }

        if (isset($map['SinkDashVectorParameters'])) {
            $model->sinkDashVectorParameters = sinkDashVectorParameters::fromMap($map['SinkDashVectorParameters']);
        }

        if (isset($map['SinkDataHubParameters'])) {
            $model->sinkDataHubParameters = sinkDataHubParameters::fromMap($map['SinkDataHubParameters']);
        }

        if (isset($map['SinkDataWorksTriggerParameters'])) {
            $model->sinkDataWorksTriggerParameters = SinkDataWorksTriggerParameters::fromMap($map['SinkDataWorksTriggerParameters']);
        }

        if (isset($map['SinkDorisParameters'])) {
            $model->sinkDorisParameters = sinkDorisParameters::fromMap($map['SinkDorisParameters']);
        }

        if (isset($map['SinkEventHouseParameters'])) {
            $model->sinkEventHouseParameters = sinkEventHouseParameters::fromMap($map['SinkEventHouseParameters']);
        }

        if (isset($map['SinkFcParameters'])) {
            $model->sinkFcParameters = sinkFcParameters::fromMap($map['SinkFcParameters']);
        }

        if (isset($map['SinkFnfParameters'])) {
            $model->sinkFnfParameters = sinkFnfParameters::fromMap($map['SinkFnfParameters']);
        }

        if (isset($map['SinkHttpsParameters'])) {
            $model->sinkHttpsParameters = SinkHttpsParameters::fromMap($map['SinkHttpsParameters']);
        }

        if (isset($map['SinkKafkaParameters'])) {
            $model->sinkKafkaParameters = sinkKafkaParameters::fromMap($map['SinkKafkaParameters']);
        }

        if (isset($map['SinkKnowledgeBaseParameters'])) {
            $model->sinkKnowledgeBaseParameters = SinkKnowledgeBaseParameters::fromMap($map['SinkKnowledgeBaseParameters']);
        }

        if (isset($map['SinkLingqueKnowledgeBaseParameters'])) {
            $model->sinkLingqueKnowledgeBaseParameters = SinkLingqueKnowledgeBaseParameters::fromMap($map['SinkLingqueKnowledgeBaseParameters']);
        }

        if (isset($map['SinkMNSParameters'])) {
            $model->sinkMNSParameters = sinkMNSParameters::fromMap($map['SinkMNSParameters']);
        }

        if (isset($map['SinkMQTTParameters'])) {
            $model->sinkMQTTParameters = SinkMQTTParameters::fromMap($map['SinkMQTTParameters']);
        }

        if (isset($map['SinkOSSParameters'])) {
            $model->sinkOSSParameters = SinkOSSParameters::fromMap($map['SinkOSSParameters']);
        }

        if (isset($map['SinkOpenSourceRabbitMQParameters'])) {
            $model->sinkOpenSourceRabbitMQParameters = sinkOpenSourceRabbitMQParameters::fromMap($map['SinkOpenSourceRabbitMQParameters']);
        }

        if (isset($map['SinkPrometheusParameters'])) {
            $model->sinkPrometheusParameters = sinkPrometheusParameters::fromMap($map['SinkPrometheusParameters']);
        }

        if (isset($map['SinkRabbitMQMetaParameters'])) {
            $model->sinkRabbitMQMetaParameters = SinkRabbitMQMetaParameters::fromMap($map['SinkRabbitMQMetaParameters']);
        }

        if (isset($map['SinkRabbitMQMsgSyncParameters'])) {
            $model->sinkRabbitMQMsgSyncParameters = SinkRabbitMQMsgSyncParameters::fromMap($map['SinkRabbitMQMsgSyncParameters']);
        }

        if (isset($map['SinkRabbitMQParameters'])) {
            $model->sinkRabbitMQParameters = sinkRabbitMQParameters::fromMap($map['SinkRabbitMQParameters']);
        }

        if (isset($map['SinkRocketMQCheckpointParameters'])) {
            $model->sinkRocketMQCheckpointParameters = sinkRocketMQCheckpointParameters::fromMap($map['SinkRocketMQCheckpointParameters']);
        }

        if (isset($map['SinkRocketMQParameters'])) {
            $model->sinkRocketMQParameters = sinkRocketMQParameters::fromMap($map['SinkRocketMQParameters']);
        }

        if (isset($map['SinkSLSParameters'])) {
            $model->sinkSLSParameters = sinkSLSParameters::fromMap($map['SinkSLSParameters']);
        }

        return $model;
    }
}
