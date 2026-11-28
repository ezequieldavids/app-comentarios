// Script temporal para verificar la conexión MCP real (no forma parte del proyecto).
import { Client } from "@modelcontextprotocol/sdk/client/index.js";
import { StdioClientTransport } from "@modelcontextprotocol/sdk/client/stdio.js";
import { readFileSync } from "node:fs";

for (const line of readFileSync(".env", "utf8").split("\n")) {
  const m = line.match(/^([A-Z_]+)=(.*)$/);
  if (m) process.env[m[1]] = m[2];
}

const transport = new StdioClientTransport({
  command: "node_modules/.bin/mcp-server-mysql",
  args: [],
  env: {
    PATH: process.env.PATH,
    MYSQL_HOST: process.env.MYSQL_HOST,
    MYSQL_PORT: process.env.MYSQL_PORT,
    MYSQL_USER: process.env.MYSQL_USER,
    MYSQL_PASS: process.env.MYSQL_PASS,
    MYSQL_DB: process.env.MYSQL_DB,
  },
});

const client = new Client({ name: "verificacion-plan-mcp", version: "1.0.0" });
await client.connect(transport);

console.log("=== Resources ===");
const resources = await client.listResources();
console.log(JSON.stringify(resources, null, 2));

console.log("=== Read mysql://tables ===");
const tables = await client.readResource({ uri: "mysql://tables" });
console.log(JSON.stringify(tables, null, 2));

console.log("=== Tools ===");
const tools = await client.listTools();
console.log(JSON.stringify(tools.tools.map(t => t.name), null, 2));

console.log("=== Query: SHOW TABLES ===");
const r1 = await client.callTool({ name: "mysql_query", arguments: { sql: "SHOW TABLES;" } });
console.log(JSON.stringify(r1, null, 2));

console.log("=== Query: DESCRIBE Respuesta ===");
const r2 = await client.callTool({ name: "mysql_query", arguments: { sql: "DESCRIBE Respuesta;" } });
console.log(JSON.stringify(r2, null, 2));

console.log("=== Prueba de permiso negado: intento de DELETE ===");
try {
  const r3 = await client.callTool({ name: "mysql_query", arguments: { sql: "DELETE FROM Comentario WHERE id = 1;" } });
  console.log(JSON.stringify(r3, null, 2));
} catch (e) {
  console.log("ERROR (esperado):", e.message);
}

await client.close();
process.exit(0);
