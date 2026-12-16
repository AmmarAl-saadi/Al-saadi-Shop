import { defineEventHandler, setHeader } from 'h3'

export default defineEventHandler(async (event) => {
  const hostUrl = 'https://al-saadi-shop.example.com';

  const robotsTxtContent = `User-agent: *
Disallow:

Sitemap: ${hostUrl}/sitemap.xml

User-agent: BUbiNG
User-agent: Genieo
User-agent: grapeshot
User-agent: JamesBOT
User-agent: ltx71 - (http://ltx71.com/)
User-agent: MJ12bot
User-agent: SeznamBot
User-agent: dotbot
User-agent: CCBot
User-agent: TinEye-bot
User-agent: PubMatic Crawler Bot
User-agent: mappydata
User-agent: Jooblebot
User-agent: grapeshot
User-agent: DomainStatsBot
User-agent: PubMaticCrawlerBot
Disallow: /`;

  // Set content type
  setHeader(event, 'Content-Type', 'text/plain');
  return robotsTxtContent;
});
