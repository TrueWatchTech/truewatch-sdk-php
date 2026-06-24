<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

use RuntimeException;

final class Client
{
    public const SDK_VERSION = "0.1.0";

    private string $baseUrl;

    public ModuleClient $account;
    public ModuleClient $aggsToMetric;
    public ModuleClient $alertPolicy;
    public ModuleClient $alertPolicyNoticeDate;
    public ModuleClient $billing;
    public ModuleClient $blacklist;
    public ModuleClient $board;
    public ModuleClient $catalogEntity;
    public ModuleClient $catalogTopology;
    public ModuleClient $channel;
    public ModuleClient $chartImage;
    public ModuleClient $checker;
    public ModuleClient $const_;
    public ModuleClient $customLoginMapping;
    public ModuleClient $dashboardCarousel;
    public ModuleClient $dataQueryRule;
    public ModuleClient $dialingRegion;
    public ModuleClient $dialingTask;
    public ModuleClient $errorTrack;
    public ModuleClient $errorTrackRule;
    public ModuleClient $fieldCfg;
    public ModuleClient $incidents;
    public ModuleClient $incidentsManage;
    public ModuleClient $incidentsSchedule;
    public ModuleClient $innerDashboard;
    public ModuleClient $issue;
    public ModuleClient $issueAutoDiscovery;
    public ModuleClient $issueNotificationPolicy;
    public ModuleClient $keyevent;
    public ModuleClient $llmCfgSet;
    public ModuleClient $logBackupCfg;
    public ModuleClient $logIndexCfg;
    public ModuleClient $loggingQueryRule;
    public ModuleClient $logmine;
    public ModuleClient $memberGroup;
    public ModuleClient $metric;
    public ModuleClient $mute;
    public ModuleClient $notes;
    public ModuleClient $notificationSchedule;
    public ModuleClient $notifyObject;
    public ModuleClient $objcSet;
    public ModuleClient $objects;
    public ModuleClient $offlineToken;
    public ModuleClient $outerFunction;
    public ModuleClient $permission;
    public ModuleClient $pipeline;
    public ModuleClient $queryData;
    public ModuleClient $role;
    public ModuleClient $rumCfgSet;
    public ModuleClient $rumSourcemap;
    public ModuleClient $selfBuiltChecker;
    public ModuleClient $serviceManage;
    public ModuleClient $servicePerformance;
    public ModuleClient $slo;
    public ModuleClient $snapshot;
    public ModuleClient $sqlQuery;
    public ModuleClient $sso;
    public ModuleClient $ssoMapping;
    public ModuleClient $ssoOld;
    public ModuleClient $tag;
    public ModuleClient $viewer;
    public ModuleClient $wkspShare;
    public ModuleClient $workspace;
    public ModuleClient $workspaceAk;
    public ModuleClient $workspaceCustomSettings;
    public ModuleClient $workspaceDataMask;
    public ModuleClient $workspaceDeclaration;
    public ModuleClient $workspaceMember;

    public function __construct(
        private readonly string $apiKey,
        string $baseUrl,
        private readonly int $timeoutSeconds = 30,
        private readonly array $headers = [],
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');

        $grouped = [];
        foreach (EndpointRegistry::all() as $endpoint) {
            $grouped[$endpoint['module']][] = $endpoint;
        }
        $this->account = new ModuleClient($this, "account", $grouped["account"] ?? []);
        $this->aggsToMetric = new ModuleClient($this, "aggs_to_metric", $grouped["aggs_to_metric"] ?? []);
        $this->alertPolicy = new ModuleClient($this, "alert_policy", $grouped["alert_policy"] ?? []);
        $this->alertPolicyNoticeDate = new ModuleClient($this, "alert_policy_notice_date", $grouped["alert_policy_notice_date"] ?? []);
        $this->billing = new ModuleClient($this, "billing", $grouped["billing"] ?? []);
        $this->blacklist = new ModuleClient($this, "blacklist", $grouped["blacklist"] ?? []);
        $this->board = new ModuleClient($this, "board", $grouped["board"] ?? []);
        $this->catalogEntity = new ModuleClient($this, "catalog_entity", $grouped["catalog_entity"] ?? []);
        $this->catalogTopology = new ModuleClient($this, "catalog_topology", $grouped["catalog_topology"] ?? []);
        $this->channel = new ModuleClient($this, "channel", $grouped["channel"] ?? []);
        $this->chartImage = new ModuleClient($this, "chart_image", $grouped["chart_image"] ?? []);
        $this->checker = new ModuleClient($this, "checker", $grouped["checker"] ?? []);
        $this->const_ = new ModuleClient($this, "const", $grouped["const"] ?? []);
        $this->customLoginMapping = new ModuleClient($this, "custom_login_mapping", $grouped["custom_login_mapping"] ?? []);
        $this->dashboardCarousel = new ModuleClient($this, "dashboard_carousel", $grouped["dashboard_carousel"] ?? []);
        $this->dataQueryRule = new ModuleClient($this, "data_query_rule", $grouped["data_query_rule"] ?? []);
        $this->dialingRegion = new ModuleClient($this, "dialing_region", $grouped["dialing_region"] ?? []);
        $this->dialingTask = new ModuleClient($this, "dialing_task", $grouped["dialing_task"] ?? []);
        $this->errorTrack = new ModuleClient($this, "error_track", $grouped["error_track"] ?? []);
        $this->errorTrackRule = new ModuleClient($this, "error_track_rule", $grouped["error_track_rule"] ?? []);
        $this->fieldCfg = new ModuleClient($this, "field_cfg", $grouped["field_cfg"] ?? []);
        $this->incidents = new ModuleClient($this, "incidents", $grouped["incidents"] ?? []);
        $this->incidentsManage = new ModuleClient($this, "incidents_manage", $grouped["incidents_manage"] ?? []);
        $this->incidentsSchedule = new ModuleClient($this, "incidents_schedule", $grouped["incidents_schedule"] ?? []);
        $this->innerDashboard = new ModuleClient($this, "inner_dashboard", $grouped["inner_dashboard"] ?? []);
        $this->issue = new ModuleClient($this, "issue", $grouped["issue"] ?? []);
        $this->issueAutoDiscovery = new ModuleClient($this, "issue_auto_discovery", $grouped["issue_auto_discovery"] ?? []);
        $this->issueNotificationPolicy = new ModuleClient($this, "issue_notification_policy", $grouped["issue_notification_policy"] ?? []);
        $this->keyevent = new ModuleClient($this, "keyevent", $grouped["keyevent"] ?? []);
        $this->llmCfgSet = new ModuleClient($this, "llm_cfg_set", $grouped["llm_cfg_set"] ?? []);
        $this->logBackupCfg = new ModuleClient($this, "log_backup_cfg", $grouped["log_backup_cfg"] ?? []);
        $this->logIndexCfg = new ModuleClient($this, "log_index_cfg", $grouped["log_index_cfg"] ?? []);
        $this->loggingQueryRule = new ModuleClient($this, "logging_query_rule", $grouped["logging_query_rule"] ?? []);
        $this->logmine = new ModuleClient($this, "logmine", $grouped["logmine"] ?? []);
        $this->memberGroup = new ModuleClient($this, "member_group", $grouped["member_group"] ?? []);
        $this->metric = new ModuleClient($this, "metric", $grouped["metric"] ?? []);
        $this->mute = new ModuleClient($this, "mute", $grouped["mute"] ?? []);
        $this->notes = new ModuleClient($this, "notes", $grouped["notes"] ?? []);
        $this->notificationSchedule = new ModuleClient($this, "notification_schedule", $grouped["notification_schedule"] ?? []);
        $this->notifyObject = new ModuleClient($this, "notify_object", $grouped["notify_object"] ?? []);
        $this->objcSet = new ModuleClient($this, "objc_set", $grouped["objc_set"] ?? []);
        $this->objects = new ModuleClient($this, "objects", $grouped["objects"] ?? []);
        $this->offlineToken = new ModuleClient($this, "offline_token", $grouped["offline_token"] ?? []);
        $this->outerFunction = new ModuleClient($this, "outer_function", $grouped["outer_function"] ?? []);
        $this->permission = new ModuleClient($this, "permission", $grouped["permission"] ?? []);
        $this->pipeline = new ModuleClient($this, "pipeline", $grouped["pipeline"] ?? []);
        $this->queryData = new ModuleClient($this, "query_data", $grouped["query_data"] ?? []);
        $this->role = new ModuleClient($this, "role", $grouped["role"] ?? []);
        $this->rumCfgSet = new ModuleClient($this, "rum_cfg_set", $grouped["rum_cfg_set"] ?? []);
        $this->rumSourcemap = new ModuleClient($this, "rum_sourcemap", $grouped["rum_sourcemap"] ?? []);
        $this->selfBuiltChecker = new ModuleClient($this, "self_built_checker", $grouped["self_built_checker"] ?? []);
        $this->serviceManage = new ModuleClient($this, "service_manage", $grouped["service_manage"] ?? []);
        $this->servicePerformance = new ModuleClient($this, "service_performance", $grouped["service_performance"] ?? []);
        $this->slo = new ModuleClient($this, "slo", $grouped["slo"] ?? []);
        $this->snapshot = new ModuleClient($this, "snapshot", $grouped["snapshot"] ?? []);
        $this->sqlQuery = new ModuleClient($this, "sql_query", $grouped["sql_query"] ?? []);
        $this->sso = new ModuleClient($this, "sso", $grouped["sso"] ?? []);
        $this->ssoMapping = new ModuleClient($this, "sso_mapping", $grouped["sso_mapping"] ?? []);
        $this->ssoOld = new ModuleClient($this, "sso_old", $grouped["sso_old"] ?? []);
        $this->tag = new ModuleClient($this, "tag", $grouped["tag"] ?? []);
        $this->viewer = new ModuleClient($this, "viewer", $grouped["viewer"] ?? []);
        $this->wkspShare = new ModuleClient($this, "wksp_share", $grouped["wksp_share"] ?? []);
        $this->workspace = new ModuleClient($this, "workspace", $grouped["workspace"] ?? []);
        $this->workspaceAk = new ModuleClient($this, "workspace_ak", $grouped["workspace_ak"] ?? []);
        $this->workspaceCustomSettings = new ModuleClient($this, "workspace_custom_settings", $grouped["workspace_custom_settings"] ?? []);
        $this->workspaceDataMask = new ModuleClient($this, "workspace_data_mask", $grouped["workspace_data_mask"] ?? []);
        $this->workspaceDeclaration = new ModuleClient($this, "workspace_declaration", $grouped["workspace_declaration"] ?? []);
        $this->workspaceMember = new ModuleClient($this, "workspace_member", $grouped["workspace_member"] ?? []);
    }

    public function request(array $endpoint, array $request = []): ApiResponseEnvelope
    {
        $route = $endpoint['path'];
        $pathValues = $request['path'] ?? [];
        foreach ($endpoint['pathParams'] as $name) {
            if (!array_key_exists($name, $pathValues)) {
                throw new RuntimeException("missing path parameter: {$name}");
            }
            $route = str_replace('{' . $name . '}', rawurlencode((string) $pathValues[$name]), $route);
        }

        $query = $this->buildQuery($request['query'] ?? []);
        $url = $this->baseUrl . '/api/v1' . $route . ($query === '' ? '' : '?' . $query);
        $body = array_key_exists('body', $request) && $request['body'] !== null
            ? json_encode($request['body'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
            : null;

        $headers = array_merge(
            [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'DF-API-KEY' => $this->apiKey,
            ],
            $this->headers,
            $request['headers'] ?? [],
        );

        $curl = curl_init($url);
        if ($curl === false) {
            throw new RuntimeException('failed to initialize curl');
        }
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $endpoint['method'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
            CURLOPT_HTTPHEADER => $this->formatHeaders($headers),
        ]);
        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $rawBody = curl_exec($curl);
        if ($rawBody === false) {
            $message = curl_error($curl);
            curl_close($curl);
            throw new RuntimeException($message);
        }
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $envelope = $this->decodeEnvelope($status, (string) $rawBody, $endpoint);
        if ($status < 200 || $status >= 300 || $envelope->success === false || $envelope->errorCode !== '') {
            throw new ApiException($envelope);
        }
        return $envelope;
    }

    private function decodeEnvelope(int $status, string $rawBody, array $endpoint): ApiResponseEnvelope
    {
        $data = $rawBody === '' ? [] : json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            $data = ['content' => $data, 'success' => true];
        }
        $content = $data['content'] ?? null;
        if (($endpoint['contentModel'] ?? null) === 'QueryDataContent' && is_array($content)) {
            $content = QueryDataContent::fromArray($content);
        }

        return new ApiResponseEnvelope(
            httpStatus: $status,
            code: $data['code'] ?? null,
            content: $content,
            pageInfo: $data['pageInfo'] ?? null,
            errorCode: (string) ($data['errorCode'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            success: ($data['success'] ?? true) !== false,
            traceId: (string) ($data['traceId'] ?? ''),
            raw: $data,
            rawBody: $rawBody,
        );
    }

    private function buildQuery(array $query): string
    {
        $pairs = [];
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            foreach (is_array($value) ? $value : [$value] as $item) {
                $pairs[] = rawurlencode((string) $key) . '=' . rawurlencode((string) $item);
            }
        }
        return implode('&', $pairs);
    }

    private function formatHeaders(array $headers): array
    {
        $result = [];
        foreach ($headers as $key => $value) {
            $result[] = $key . ': ' . $value;
        }
        return $result;
    }
}
