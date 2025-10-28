# Tell us about the hardest technical problem you had to solve. Any problem is okay – a compelling architectural decision, a hard-to-track bug, a performance or scaling issue, etc. Please outline the problem as you would describe it to a colleague.

Probably one of the hardest problems I had to deal with was the N+1 query problem in GraphQL. Because of the nested nature of GraphQL resolvers, it's often the case that each resolver function needs to fetch its own data, usually in the form of a database read query. Therefore resolving complex queries that execute several resolver functions can result in multiple round-trips to the database, sometimes even hundreds! This can also use up all the available database connections, causing the queries to pile up and time out, leading to unpredicatable and unstable behavior in the application.

I solved this problem by using a library called DataLoader, which batches queries from each execution frame together into a single data fetch and caches the results. However it wasn't that simple because my application is built using Adonis.js which includes an ORM called Lucid. When using an ORM, you specify the relations between your data models, and the ORM handles the joins for you when querying related data. However, DataLoader doesn't know about the ORM so I had to adapt my resolvers to fetch only the primary entity in the initial query and then using separate DataLoaders for related entities. This required a shift from traditional eager loading to a more lazy-loading approach, which was a large and potentially risky change to make to the application.

It required careful planning and testing to ensure that the change would not break existing functionality, but in the end it relieved a lot of the performance issues we were having with GraphQL queries, including high CPU load on the RDS instance and connection acquisition timeouts.

Later on, I faced another challenge when my client was not comfortable with the idea that with GraphQL, it's possible to design any query based on the schema therefore making it possible to fetch data outside of the use cases specific to the React front-end. This is also a potential security risk because it's possible for a malicious user to craft a query that could potentially overload the database or cause a denial of service attack. To solve this problem, I implemented a query whitelist that only allows certain queries to be executed. The way this works is each operation is named and saved to its own GQL file. When the server starts, it loads all the files in the whitelist directory, creates a hash, and adds them to a map. Then when a query is received, the the controller checks the map to see if the query is allowed. If it is, it executes the query, otherwise it returns an error. In this way it also saves some bandwidth because the React client only needs to send the query hash in the request payload.

# Tell us about your production experience with two different technologies that are solving a similar problem. It could be two different programming languages, two different frameworks, two different databases, services, etc.

Continuing in the theme of GraphQL, let's talk about REST vs. GraphQL APIs.

Early on in one of my most recent projects, I was faced with a decision of which API design architecture to use. Recognizing that each is better suited to a certain set of use cases, I ended up deciding to use both: GraphQL for the React front-end, and REST for the customer-facing API and internal business integrations.

GraphQL is good for a "UI-driven" API because it pays dividends for both developer experience as well as the user experience. It's good for DX because it's easy to add new features by simply extending the schema and adding new resolvers, it's self-documenting via the schema file, and you get data validation for free. It's good for the UX because it allows the client to specify exactly which fields it wants, requiring less bandwidth and fewer requests, which can be a small but meaningful performance boost for mobile clients with limited bandwidth.

On the other hand REST is good because it's simple and easy to understand, and it's a well-known standard. It gives you more control over how the API is used, it's generally easier to query, and each endpoint can be fine tuned to for performance and caching. Also thanks to standards like OpenAPI it's easy to publish documentation and generate TypeScript interfaces for it. This is overall more suited for third party and internal business logic where the use cases are more well-defined and don't change as often.

# What is your current Tech Stack and favourite Tech Stack to work with? Are you open to working with other technologies?

Compared to a lot of developers, I am usually not strongly opinionated about tooling. I'm more interested in solving problems and building things than I am in the specific technologies I use to do it. With that in mind, I find it's generally a good idea to stick to technologies that are tried and true and have a large community of users, so for simple websites I generally stick to the React/Node ecosystem.

I also love to learn so I'm generally adaptable to the requirements of a specific project. I've worked with a lot of different technologies over the years, and I'm always excited to learn new ones. For example, there have also been times where I most developed in PHP and Python on the server side.

# Tell us about a time when you received feedback that challenged your work or ideas. How did you handle the feedback?

I can't think of any specific instance because I think challenges to my work and ideas are a normal part of the development process.

I invite criticism because it means that the other person is as invested in the outcome as I am, and project success is always what matters the most to me, not personal ego.

I take to heart the principal of "strong opinions, loosely held" because it encapsulates this idea nicely: "Strong opinions" means you care and are invested in the project, while "loosely held" means you recognize that only through compromise and teamwork can you end up with the best possible result.

# Why Automattic and why now?

I have always admired Automattic because of the company's commitment to open source as well as pioneering the remote-first work model. I have been working remotely since 2014 and I love it, but I think there are not many companies that know how to do it right.

Also on a personal level, I've been working on the same projects for a while now and I'm looking for a new challenge. I would also say my current client is not particularly strong in the area of managing a remote-team or fostering a strong sense of community and culture. From listening to several podcasts with Matt, I get the sense that Automattic is a company that really cares about its employees and has a strong sense of community, and I would love to be a part of that.
