<?php

use App\Mcp\Servers\LaundryServer;
use Laravel\Mcp\Facades\Mcp;

// MCP server for AI clients (Layan)
Mcp::web('/mcp/laundry', LaundryServer::class);